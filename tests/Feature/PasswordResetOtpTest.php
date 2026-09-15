<?php
namespace Tests\Feature;

use App\Models\PasswordResetOtp;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordResetOtpTest extends TestCase
{
    use DatabaseTransactions;

    /** Each test starts with a clean rate-limiter bucket; they share one IP. */
    protected function setUp(): void
    {
        parent::setUp();
        \Illuminate\Support\Facades\Cache::flush();
    }

    private function newUser(): User
    {
        return User::create([
            'email' => 'fp-'.uniqid().'@example.test',
            'password' => Hash::make('OldPassw0rd!'),
            'role_id' => Role::first()->id,
            'is_active' => true, 'is_confirmed' => true,
        ]);
    }

    private function start(): array
    {
        $u = $this->newUser();
        $this->post('/forgot-password/send-otp', ['email' => $u->email]);
        return [$u, PasswordResetOtp::where('user_id', $u->id)->first()];
    }

    private function otpError(): ?string
    {
        $e = session('errors') ? session('errors')->get('otp') : [];
        return $e[0] ?? null;
    }

    /** The window must survive a realistic delivery + read delay. */
    public function test_a_correct_code_is_accepted_across_the_whole_window(): void
    {
        foreach ([0, 60, 180, 240, 600, 890] as $delay) {
            [$u, $otp] = $this->start();
            $this->travel($delay)->seconds();
            $this->post('/forgot-password/verify-otp', ['otp' => (string) $otp->otp]);
            fwrite(STDERR, sprintf("  after %4ds -> step=%-10s %s\n",
                $delay, var_export(session('reset_step'), true), $this->otpError() ?? 'accepted'));
            $this->assertSame('password', session('reset_step'), "rejected after {$delay}s");
            $this->travelBack();
        }
    }

    public function test_the_code_still_expires_eventually(): void
    {
        [$u, $otp] = $this->start();
        $this->travel(15 * 60 + 5)->seconds();
        $this->post('/forgot-password/verify-otp', ['otp' => (string) $otp->otp]);
        fwrite(STDERR, "  after 905s -> step=".var_export(session('reset_step'), true)
            ." error=\"".$this->otpError()."\"\n");
        $this->assertSame('otp', session('reset_step'));
        $this->travelBack();
    }

    /** An expired code must offer Resend immediately, not another 60s lockout. */
    public function test_expiry_clears_the_resend_cooldown(): void
    {
        [$u, $otp] = $this->start();
        $c = app(\App\Http\Controllers\Auth\ForgotPasswordController::class);
        fwrite(STDERR, "  cooldown right after send: ".$c->resendRetryAfter()."s\n");
        $this->assertGreaterThan(0, $c->resendRetryAfter());

        $this->travel(15 * 60 + 5)->seconds();
        $this->post('/forgot-password/verify-otp', ['otp' => (string) $otp->otp]);
        $after = $c->resendRetryAfter();
        fwrite(STDERR, "  cooldown after expired verify: {$after}s (resend offered immediately)\n");
        $this->assertSame(0, $after);
        $this->travelBack();
    }

    /** A wrong guess must not re-lock Resend either. */
    public function test_a_wrong_guess_does_not_extend_the_cooldown(): void
    {
        [$u, $otp] = $this->start();
        $c = app(\App\Http\Controllers\Auth\ForgotPasswordController::class);
        $this->travel(70)->seconds();
        $before = $c->resendRetryAfter();
        $this->post('/forgot-password/verify-otp', ['otp' => '000000']);
        $after = $c->resendRetryAfter();
        fwrite(STDERR, "  70s after send: cooldown before={$before}s after wrong guess={$after}s"
            ." error=\"".$this->otpError()."\"\n");
        $this->assertSame(0, $before);
        $this->assertSame(0, $after);
        $this->travelBack();
    }

    public function test_resend_is_refused_while_the_cooldown_runs(): void
    {
        [$u, $otp] = $this->start();
        $r = $this->postJson('/forgot-password/resend-otp');
        fwrite(STDERR, "  immediate resend -> {$r->status()} ".json_encode($r->json())."\n");
        $this->assertSame(429, $r->status());
        // must be OUR cooldown, not the route throttle
        $this->assertArrayHasKey('retry_after', $r->json());

        $this->travel(61)->seconds();
        $r = $this->postJson('/forgot-password/resend-otp');
        fwrite(STDERR, "  resend after 61s -> {$r->status()} ".json_encode($r->json())."\n");
        $this->assertSame(200, $r->status());
        $this->travelBack();
    }

    public function test_pasted_codes_with_stray_characters_are_accepted(): void
    {
        foreach ([' CODE', "CODE\u{00A0}", 'CODE ', "C O D E"] as $tpl) {
            [$u, $otp] = $this->start();
            $sent = (string) $otp->otp;
            $payload = $tpl === 'C O D E'
                ? implode(' ', str_split($sent, 3))
                : str_replace('CODE', $sent, $tpl);
            $this->post('/forgot-password/verify-otp', ['otp' => $payload]);
            fwrite(STDERR, "  ".json_encode($payload)." -> ".var_export(session('reset_step'), true)."\n");
            $this->assertSame('password', session('reset_step'));
        }
    }

    public function test_end_to_end_password_actually_changes(): void
    {
        [$u, $otp] = $this->start();
        $this->travel(500)->seconds();
        $this->post('/forgot-password/verify-otp', ['otp' => (string) $otp->otp]);
        $this->post('/forgot-password/reset', [
            'password' => 'BrandNewPass1', 'password_confirmation' => 'BrandNewPass1',
        ]);
        $u->refresh();
        fwrite(STDERR, "  password changed after 500s delay: ".var_export(Hash::check('BrandNewPass1', $u->password), true)."\n");
        $this->assertTrue(Hash::check('BrandNewPass1', $u->password));
        $this->assertSame(0, PasswordResetOtp::where('user_id', $u->id)->count());
        $this->travelBack();
    }
}
