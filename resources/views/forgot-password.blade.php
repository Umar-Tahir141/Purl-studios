<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon.png') }}?v=2">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PurlStudios – Reset Password</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @vite(['resources/css/forgot-password.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="fp-body">

<div class="fp-wrapper">

    <div class="fp-card">
         <div class="fp-logo">
        <a href="{{ route('home') }}" data-turbo="false">
            <img src="{{ asset('images/logo-purple.png') }}" alt="PurlStudios">
        </a>
    </div>

        {{-- ══════════════════════ STEP 1: EMAIL ══ --}}
        <form action="{{ route('password.send-otp') }}" method="POST" id="fp-email-form"
              data-turbo="false"
              style="{{ session('reset_step') ? 'display:none' : '' }}">
            @csrf

            @if($errors->any() && !session('reset_step'))
                <div class="fp-alert fp-alert-error">{{ $errors->first() }}</div>
            @endif

            <div class="fp-step-title">Forgot your password?</div>
            <p class="fp-subtext">
                Enter the email address associated with your account and we'll send you a verification code.
            </p>

            <div class="fp-field">
                <input type="email" name="email" placeholder="Email Address"
                       required autocomplete="email" value="{{ old('email') }}">
            </div>

            <button type="submit" class="fp-btn" id="fp-email-submit">Next</button>

            <div class="fp-link-row">
                Remembered it? <a href="{{ route('login') }}">Back to login</a>
            </div>
        </form>

        {{-- ══════════════════════ STEP 2: OTP ══ --}}
        <form action="{{ route('password.verify-otp') }}" method="POST" id="fp-otp-form"
              data-turbo="false"
              style="{{ session('reset_step') === 'otp' ? '' : 'display:none' }}">
            @csrf

            <div class="fp-progress-container"><div class="fp-progress-bar" style="width:50%"></div></div>
            <div class="fp-step-title">Verify your email</div>

            @if(session('reset_step') === 'otp' && $errors->has('otp'))
                <div class="fp-alert fp-alert-error">{{ $errors->first('otp') }}</div>
            @endif

            <p class="fp-otp-info">
                We sent a 6-digit code to <strong>{{ session('reset_email') }}</strong>.<br>
                Enter it below to continue.<br>
                <small>This code is valid for {{ $otpTtlMinutes }} minutes.</small>
            </p>

            <div class="fp-field fp-otp-field">
                <input type="text" name="otp" maxlength="6" placeholder="000000" required
                       autocomplete="one-time-code" inputmode="numeric">
            </div>

            <div class="fp-resend-row">
                <span id="fp-otp-countdown">
                    Resend code available in <span id="fp-otp-timer">60</span>s
                </span>
                <button type="button" id="fp-resend-otp-btn" class="fp-resend-btn" style="display:none;">
                    Resend Code
                </button>
            </div>

            <button type="submit" class="fp-btn">Verify Code</button>
        </form>

        {{-- ══════════════════════ STEP 3: NEW PASSWORD ══ --}}
        <form action="{{ route('password.reset') }}" method="POST" id="fp-password-form"
              data-turbo="false"
              style="{{ session('reset_step') === 'password' ? '' : 'display:none' }}">
            @csrf

            <div class="fp-progress-container"><div class="fp-progress-bar" style="width:100%"></div></div>
            <div class="fp-step-title">Set a new password</div>

            @if(session('reset_step') === 'password' && $errors->has('password'))
                <div class="fp-alert fp-alert-error">{{ $errors->first('password') }}</div>
            @endif

            <div class="fp-field-wrap" id="fp-wrap-password">
                <div class="fp-field">
                    <input type="password" name="password" id="fp-new-password"
                           placeholder="New Password (min 8 chars, upper + lower + number)"
                           required autocomplete="new-password">
                </div>
                <div class="fp-field-error" id="fp-err-password">
                    Min 8 characters with uppercase, lowercase and a number.
                </div>
            </div>

            <div class="fp-field-wrap" id="fp-wrap-confirm" style="margin-top:14px;">
                <div class="fp-field">
                    <input type="password" name="password_confirmation" id="fp-confirm-password"
                           placeholder="Confirm New Password"
                           required autocomplete="new-password">
                </div>
                <div class="fp-field-error" id="fp-err-confirm">Passwords do not match.</div>
            </div>

            <button type="submit" class="fp-btn">Update Password</button>
        </form>

    </div>
</div>

<script>
    window.fpData = {
        resetStep: @json(session('reset_step')),
        // Seconds still owed on the resend cooldown, measured from when a code
        // was last SENT. A failed verification sends nothing, so this is
        // normally already 0 and Resend is offered immediately instead of
        // locking the person out for another minute.
        resendAfter: @json($resendAfter),
        cooldown: @json($resendCooldown),
    };
    window.fpRoutes = {
        resendOtp: "{{ route('password.resend-otp') }}",
    };
</script>

@vite(['resources/js/forgot-password.js', 'resources/js/app.js'])

</body>
</html>