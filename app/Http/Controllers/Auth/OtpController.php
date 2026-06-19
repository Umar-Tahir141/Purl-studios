<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmailOtp;
use Illuminate\Http\Request;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{

    public function show()
    {
        return view('verify-otp');
    }


    public function verify(Request $request)
{

    $request->validate([
        'otp'=>'required|digits:6'
    ]);


    $user = User::find(session('verify_user_id'));


    if(!$user){

        return redirect()
            ->route('login')
            ->withErrors([
                'otp'=>'Verification session expired.'
            ]);

    }



    $otpRecord = EmailOtp::where('user_id',$user->id)
        ->where('otp',$request->otp)
        ->first();



    if(!$otpRecord){

        return back()->withErrors([
            'otp'=>'Invalid OTP.'
        ]);

    }



    if(now()->greaterThan($otpRecord->expires_at)){

        return back()->withErrors([
            'otp'=>'OTP has expired.'
        ]);

    }



    // Verify account
    $user->update([

        'is_confirmed'=>true,

        'email_verified_at'=>now()

    ]);



    // Remove all OTPs
    EmailOtp::where('user_id',$user->id)->delete();



    session()->forget('verify_user_id');



    return redirect()
        ->route('login')
        ->with(
            'success',
            'Email verified successfully. You can login now.'
        );

}

    public function resend()
{
    $userId = session('verify_user_id');

    if (!$userId) {
        return back()->withErrors([
            'otp' => 'Session expired. Please register again.'
        ]);
    }


    $user = User::find($userId);

    if (!$user) {
        return back()->withErrors([
            'otp' => 'User not found.'
        ]);
    }


    // Delete old OTP
    EmailOtp::where('user_id', $user->id)->delete();


    // Generate new OTP
    $otp = random_int(100000,999999);


    // Save new OTP
    EmailOtp::create([
        'user_id' => $user->id,
        'otp' => $otp,
        'expires_at' => now()->addMinutes(3),
    ]);


    // Send new OTP
    Mail::to($user->email)
        ->send(new OtpMail($otp));


    return back()->with('success','A new OTP has been sent to your email.');
}

}