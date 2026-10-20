<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Same template/pattern as your existing OtpMail (registration verification),
 * just a separate class + view so the wording can describe the Billing PIN
 * purpose without touching the registration flow at all.
 */
class BillingPinOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function build()
    {
        return $this->view('emails.billing-pin-otp')
            ->subject('Your Purl Studios Billing PIN Code');
    }
}
