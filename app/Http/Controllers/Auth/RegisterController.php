<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Mail\OtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function showForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('login-form');
    }

    public function checkEmail(Request $request)
{
    $email = strtolower($request->email);

    $user = User::where('email',$email)->first();


    if(!$user){

        return response()->json([
            'exists'=>false,
            'confirmed'=>false
        ]);

    }


    return response()->json([
        'exists'=>true,
        'confirmed'=>(bool)$user->is_confirmed
    ]);
}

    public function register(RegisterRequest $request)
{
    $validated = $request->validated();


    DB::beginTransaction();

    try {


        $email = strtolower($validated['email']);


        $user = User::where('email',$email)->first();

        /*
        |--------------------------------------------------------------------------
        | Existing pending account
        |--------------------------------------------------------------------------
        */

        if($user && !$user->is_confirmed){


            $user->update([

                'password' => Hash::make($validated['password']),

            ]);



            UserProfile::updateOrCreate(

                [
                    'user_id'=>$user->id
                ],

                [

                'first_name'=>$validated['first_name'],
                'last_name'=>$validated['last_name'],
                'brand_name'=>$validated['brand_name'],

                'situation'=>$validated['situation'] ?? null,

                'production_volume'=>$validated['production_volume'] ?? null,

                'design_familiarity'=>$validated['design_familiarity'] ?? null,

                'used_before'=>isset($validated['used_before'])
                    ? filter_var(
                        $validated['used_before'],
                        FILTER_VALIDATE_BOOLEAN
                    )
                    : null,

                ]

            );


        }



        /*
        |--------------------------------------------------------------------------
        | New account
        |--------------------------------------------------------------------------
        */

        elseif(!$user){


            $user = User::create([

                'email'=>$email,

                'password'=>Hash::make($validated['password']),

                'role_id'=>1,

                'is_active'=>true,

                'is_confirmed'=>false,

            ]);



            UserProfile::create([

                'user_id'=>$user->id,

                'first_name'=>$validated['first_name'],

                'last_name'=>$validated['last_name'],

                'brand_name'=>$validated['brand_name'],

                'situation'=>$validated['situation'] ?? null,

                'production_volume'=>$validated['production_volume'] ?? null,

                'design_familiarity'=>$validated['design_familiarity'] ?? null,

                'used_before'=>isset($validated['used_before'])
                    ? filter_var(
                        $validated['used_before'],
                        FILTER_VALIDATE_BOOLEAN
                    )
                    : null,

            ]);

        }



        /*
        |--------------------------------------------------------------------------
        | Generate fresh OTP
        |--------------------------------------------------------------------------
        */


        EmailOtp::where('user_id',$user->id)->delete();


        $otp=random_int(100000,999999);



        EmailOtp::create([

            'user_id'=>$user->id,

            'otp'=>$otp,

            'expires_at'=>now()->addMinutes(3),

        ]);



        DB::commit();



        session([
            'verify_user_id'=>$user->id
        ]);



        Mail::to($user->email)
            ->send(new OtpMail($otp));




    }
    catch(\Throwable $e){

        DB::rollBack();


        Log::error('Registration failed',[
            'error'=>$e->getMessage()
        ]);


        return back()
        ->withInput(
            $request->except(
                'password',
                'password_confirmation'
            )
        )
        ->withErrors([
            'email'=>$e->getMessage()
        ]);

    }



    return redirect()

        ->route('login')

        ->with('verify_step',true)

        ->with(
            'success',
            'Verification code sent to your email.'
        );
}

/* not verified unconfirmed unverified through otp */
    public function resendExistingOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $user = User::where(
        'email',
        strtolower($request->email)
    )
    ->where('is_confirmed', false)
    ->first();

    if(!$user){
        return response()->json([
            'success' => false
        ],404);
    }

    EmailOtp::where('user_id',$user->id)->delete();

    $otp = random_int(100000,999999);

    EmailOtp::create([
        'user_id' => $user->id,
        'otp' => $otp,
        'expires_at' => now()->addMinutes(3),
    ]);

    session([
        'verify_user_id' => $user->id
    ]);

    Mail::to($user->email)
        ->send(new OtpMail($otp));

    return response()->json([
        'success' => true
    ]);
}

}
