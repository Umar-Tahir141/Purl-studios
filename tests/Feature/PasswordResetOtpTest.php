<?php

namespace Tests\Feature;

use App\Models\PasswordResetOtp;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Guards the password reset flow against the regression that made it unusable.
 *
 * The emailed code used to live for three minutes. That has to cover the mail
 * provider handing off the message, the message landing, the person noticing
 * it and coming back to type six digits - and it routinely did not. A correct
 * code was answered with "This code has expired", the view re-rendered at the
 * OTP step, and its 60-second resend lockout restarted, so the person bounced
 * between resending and expiring and never reached the password step.
 *
 * Everything here drives the real HTTP endpoints. Nothing reaches into the
 * controller's internals, so these tests keep working if those change.
 */
class PasswordResetOtpTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // The suite shares one client IP, so the route throttles would
        // otherwise leak between tests.
        Cache::flush();
    }

    private function newUser(): User
    {
        return User::create([
            'email'        => 'fp-'.uniqid('', true).'@example.test',
            'password'     => Hash::make('OldPassw0rd!'),
            'role_id'      => Role::first()->id,
            'is_active'    => true,
            'is_confirmed' => true,
        ]);
    }

    /** @return array{0: User, 1: PasswordResetOtp} */
    private function startFlow(): array
    {
        $user = $this->newUser();
        $this->post('/forgot-password/send-otp', ['email' => $user->email]);

        $otp = PasswordResetOtp::where('user_id', $user->id)->first();
        $this->assertNotNull($otp, 'send-otp did not create a code (throttled?)');

        return [$user, $otp];
    }

    private function otpError(): ?string
    {
        $errors = session('errors') ? session('errors')->get('otp') : [];

        return $errors[0] ?? null;
    }

    /**
     * Seconds left on the resend cooldown, read the way the browser learns it:
     * by asking the resend endpoint. 200 means another code may be sent now.
     */
    private function cooldownRemaining(): int
    {
        $response = $this->postJson('/forgot-password/resend-otp');

        return $response->status() === 200
            ? 0
            : (int) ($response->json('retry_after') ?? -1);
    }

    public function test_a_correct_code_is_accepted_across_the_whole_window(): void
    {
        foreach ([0, 60, 180, 240, 600, 890] as $delay) {
            [, $otp] = $this->startFlow();

            $this->travel($delay)->seconds();
            $this->post('/forgot-password/verify-otp', ['otp' => (string) $otp->otp]);

            $this->assertSame(
                'password',
                session('reset_step'),
                "A correct code was rejected {$delay}s after it was sent: ".($this->otpError() ?? '')
            );

            $this->travelBack();
        }
    }

    public function test_the_code_still_expires_eventually(): void
    {
        [, $otp] = $this->startFlow();

        $this->travel(15 * 60 + 5)->seconds();
        $this->post('/forgot-password/verify-otp', ['otp' => (string) $otp->otp]);

        $this->assertSame('otp', session('reset_step'));
        $this->assertStringContainsString('expired', strtolower($this->otpError() ?? ''));

        $this->travelBack();
    }

    /**
     * An expired code must hand back the Resend button straight away. Making
     * the person wait out another cooldown for a code that is already dead is
     * what turned one miss into an endless loop.
     */
    public function test_an_expired_code_clears_the_resend_cooldown(): void
    {
        [, $otp] = $this->startFlow();

        $this->travel(15 * 60 + 5)->seconds();
        $this->post('/forgot-password/verify-otp', ['otp' => (string) $otp->otp]);

        $this->assertSame(0, $this->cooldownRemaining(), 'Resend was still locked after an expired code');

        $this->travelBack();
    }

    /** A wrong guess sends no mail, so it must not re-lock Resend either. */
    public function test_a_wrong_guess_does_not_extend_the_cooldown(): void
    {
        [, $otp] = $this->startFlow();

        $this->travel(70)->seconds();
        $this->post('/forgot-password/verify-otp', ['otp' => '000000']);

        $this->assertSame('otp', session('reset_step'));
        $this->assertSame(0, $this->cooldownRemaining(), 'A wrong guess re-locked Resend');

        $this->travelBack();
    }

    /** The endpoint sends real mail, so it cannot rely on a hidden button. */
    public function test_resend_is_refused_while_the_cooldown_runs(): void
    {
        $this->startFlow();

        $response = $this->postJson('/forgot-password/resend-otp');
        $response->assertStatus(429);
        // Must be the flow's own cooldown, not the blanket route throttle.
        $this->assertArrayHasKey('retry_after', $response->json());
        $this->assertGreaterThan(0, $response->json('retry_after'));

        $this->travel(61)->seconds();
        $this->postJson('/forgot-password/resend-otp')->assertStatus(200);

        $this->travelBack();
    }

    /** Codes get pasted out of HTML mail, spaces and nbsp included. */
    public function test_pasted_codes_with_stray_characters_are_accepted(): void
    {
        $templates = [' CODE', "CODE\u{00A0}", 'CODE ', 'SPLIT'];

        foreach ($templates as $template) {
            [, $otp] = $this->startFlow();
            $sent = (string) $otp->otp;

            $payload = $template === 'SPLIT'
                ? implode(' ', str_split($sent, 3))
                : str_replace('CODE', $sent, $template);

            $this->post('/forgot-password/verify-otp', ['otp' => $payload]);

            $this->assertSame(
                'password',
                session('reset_step'),
                'Rejected a pasted code: '.json_encode($payload)
            );
        }
    }

    /**
     * Laravel's inline `throttle:10,1` keys its counter on sha1(domain|ip)
     * alone - the route is not part of the signature - so every inline
     * throttled route shares one bucket. Guessing codes would then eat the
     * allowance for sending them. Named limiters keep the buckets apart.
     */
    public function test_guessing_codes_does_not_exhaust_the_sending_allowance(): void
    {
        $this->startFlow();

        // Burn the whole verify allowance on wrong guesses.
        for ($i = 0; $i < 12; $i++) {
            $this->post('/forgot-password/verify-otp', ['otp' => '000000']);
        }

        // Sending must still be possible for a different person.
        $other = $this->newUser();
        $this->post('/forgot-password/send-otp', ['email' => $other->email]);

        $this->assertNotNull(
            PasswordResetOtp::where('user_id', $other->id)->first(),
            'Wrong guesses consumed the send-otp allowance - the throttle buckets are shared'
        );
    }

    public function test_the_password_actually_changes_end_to_end(): void
    {
        [$user, $otp] = $this->startFlow();

        $this->travel(500)->seconds();
        $this->post('/forgot-password/verify-otp', ['otp' => (string) $otp->otp]);
        $this->post('/forgot-password/reset', [
            'password'              => 'BrandNewPass1',
            'password_confirmation' => 'BrandNewPass1',
        ]);

        $user->refresh();

        $this->assertTrue(Hash::check('BrandNewPass1', $user->password), 'Password was not updated');
        $this->assertSame(0, PasswordResetOtp::where('user_id', $user->id)->count(), 'Used code was not cleared');

        $this->travelBack();
    }
}
