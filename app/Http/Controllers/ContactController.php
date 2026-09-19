<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public function show(): \Illuminate\View\View
    {
        return view('contact');
    }

    /**
     * Handle the Contact Us form submission.
     *
     * Mirrors the OTP mailer's own pattern (App\Http\Controllers\Auth\OtpController):
     * Mail::to(...)->send(new SomeMailable(...)) on the app's default mailer, which
     * is already wired to the Resend SMTP credentials in production. A delivery
     * failure is caught and reported rather than surfaced as a 500, matching how
     * StripeCheckoutController degrades a third-party outage into a clean error
     * message instead of a server error page.
     */
    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name'    => ['required', 'string', 'max:120'],
            'email'        => ['required', 'email', 'max:190'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'message'      => ['required', 'string', 'max:5000'],
            // Honeypot: a real visitor never sees or fills this field (hidden by CSS).
            'company_site' => ['prohibited'],
        ]);

        try {
            Mail::to('info@purlstudios.com')->send(new ContactFormMail(
                fullName: $validated['full_name'],
                email: $validated['email'],
                companyName: $validated['company_name'] ?? null,
                messageBody: $validated['message'],
            ));
        } catch (TransportExceptionInterface|\Throwable $e) {
            Log::error('Contact form email failed to send.', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->withErrors(['message' => "Something went wrong sending your message. Please try again, or email us directly at info@purlstudios.com."]);
        }

        return back()->with('success', "Thanks, {$validated['full_name']} - we've received your message and will get back to you shortly.");
    }
}
