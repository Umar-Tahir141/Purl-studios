<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon.png') }}?v=2">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="turbo-visit-control" content="reload">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PurlStudios</title>
  
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @vite(['resources/css/login.css', 'resources/js/app.js'])
    
</head>
<body>
<div class="wrapper">
    <div class="title-text">
        <a href="{{ route('home') }}" class="title login" data-turbo="false">
            <img src="{{ asset('images/logo-purple.png') }}" alt="PurlStudios" class="logo">
        </a>
        <a href="{{ route('home') }}" class="title signup" data-turbo="false">
            <img src="{{ asset('images/logo-purple.png') }}" alt="PurlStudios" class="logo">
        </a>
    </div>

    <div class="form-container">
        <div class="slide-controls">
            <input type="radio" name="slide" id="login"
                {{ old('_tab','login') === 'login' ? 'checked' : '' }}>
            <input type="radio" name="slide" id="signup"
                {{ old('_tab','login') === 'signup' ? 'checked' : '' }}>
            <label for="login"  class="slide login">Login</label>
            <label for="signup" class="slide signup">Signup</label>
            <div class="slider-tab"></div>
        </div>

        <div class="form-inner">

            {{-- ══════════════════════════════ LOGIN FORM ══ --}}
            <form action="{{ route('login.post') }}" method="POST"
                  class="login" id="login-form" data-turbo="false">
                @csrf
                <input type="hidden" name="_tab" value="login">

                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->has('email') && old('_tab') === 'login')
                    <div class="alert-error">{{ $errors->first('email') }}</div>
                @endif

                <div class="field">
                    <input type="email" name="email" placeholder="Email Address"
                           value="{{ old('email') }}" required autocomplete="email"
                           class="{{ $errors->has('email') && old('_tab') === 'login' ? 'is-invalid' : '' }}">
                </div>
                <div class="field" style="margin-top: 15px !important;">
                    <input type="password" name="password" placeholder="Password"
                           required autocomplete="current-password">
                </div>

                <div class="remember-me">
    <label>
        <input type="checkbox" name="remember" value="1"
            {{ old('remember') ? 'checked' : '' }}>
        <span>Remember me</span>
    </label>
</div>

                <div class="btn-cont">
                    <div class="pass-link">
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </div>
                    <button type="submit" class="login-btn" id="login-submit">Login</button>
                </div>

                <div class="or-divider"><span></span><p>OR</p><span></span></div>

                <div class="google-login">
                    <a href="{{ route('google.redirect') }}" class="google-btn">
                        <img src="https://e7.pngegg.com/pngimages/882/225/png-clipart-google-logo-google-logo-google-search-icon-google-text-logo-thumbnail.png" alt="Google">
                        Continue with Google
                    </a>
                </div>

                <div class="signup-link">
                    Not a member? <a href="#" id="go-signup">Signup now</a>
                </div>
            </form>


            {{-- ══════════════════════════════ SIGNUP PANEL ══ --}}
            <div class="signup-panel" id="signup-panel">

                {{-- Registration form steps 1–5 --}}
                <form action="{{ route('register') }}" method="POST"
                      id="signup-form"
                      style="{{ session('verify_step') ? 'display:none' : '' }}" data-turbo="false">
                    @csrf
                    <input type="hidden" name="_tab" value="signup">
                    <input type="hidden" name="situation"          id="h_situation">
                    <input type="hidden" name="production_volume"  id="h_production_volume">
                    <input type="hidden" name="design_familiarity" id="h_design_familiarity">
                    <input type="hidden" name="used_before"        id="h_used_before">

                    {{-- Server-side errors (shown on return after failed submit) --}}
                    @if($errors->any() && old('_tab') === 'signup')
                        <div class="alert-error" id="server-errors">
                            <ul style="margin:0;padding-left:16px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- ── Step 1: Account details ── --}}
                    <div id="step-1">

                        {{-- Email --}}
                        <div class="field-wrap" id="wrap-email">
                            <div class="field">
                                <input type="email" name="email" id="reg-email"
                                       placeholder="Email Address"
                                       value="{{ old('email') }}"
                                       required autocomplete="email">
                            </div>
                            <div class="checking-email" id="email-checking">Checking…</div>
                            <div class="field-error" id="err-email">Please enter a valid email address.</div>
                            <div class="alert-warning" id="email-warning" style="display:none;">
    This email was registered before but wasn't verified.
    Continue to verify your email.
</div>
                        </div>

                        {{-- First / Last name --}}
<div style="margin-top:15px;display:flex;gap:10px;margin-bottom:0;" id="name-row">
    <div style="flex:1;" id="wrap-first">
        <div class="field">
            <input type="text" name="first_name" id="reg-first"
                   placeholder="First Name"
                   value="{{ old('first_name') }}"
                   required autocomplete="given-name">
        </div>
        <div class="field-error" id="err-first" style="color:#dc2626;font-size:11px;margin-top:3px;padding-left:4px;display:none;min-height:16px;">First name is required.</div>
    </div>
    <div style="flex:1;" id="wrap-last">
        <div class="field">
            <input type="text" name="last_name" id="reg-last"
                   placeholder="Last Name"
                   value="{{ old('last_name') }}"
                   required autocomplete="family-name">
        </div>
        <div class="field-error" id="err-last" style="color:#dc2626;font-size:11px;margin-top:3px;padding-left:4px;display:none;min-height:16px;">Last name is required.</div>
    </div>
</div>

                        {{-- Brand name --}}
                        <div class="field-wrap" id="wrap-brand">
                            <div class="field">
                                <input type="text" name="brand_name" id="reg-brand"
                                       placeholder="Company / Brand Name"
                                       value="{{ old('brand_name') }}"
                                       required>
                            </div>
                            <div class="field-error" id="err-brand">Required.</div>
                        </div>

                        {{-- Password --}}
                        <div class="field-wrap" id="wrap-password">
                            <div class="field">
                                <input type="password" name="password" id="reg-password"
                                       placeholder="Password (min 8 chars, upper + lower + number)"
                                       required autocomplete="new-password">
                            </div>
                            <div class="field-error" id="err-password">
                                Min 8 characters with uppercase, lowercase and a number.
                            </div>
                        </div>

                        {{-- Confirm password --}}
                        <div class="field-wrap" id="wrap-confirm">
                            <div class="field">
                                <input type="password" name="password_confirmation" id="reg-confirm"
                                       placeholder="Confirm password"
                                       required autocomplete="new-password">
                            </div>
                            <div class="field-error" id="err-confirm">Passwords do not match.</div>
                        </div>

                        <div class="btn-cont">
                            {{-- type=button so it never submits the form --}}
                            <button type="button" class="next-btn" id="step1-next">Next</button>
                        </div>
                    </div>{{-- end step-1 --}}

                    {{-- Step 2 --}}
                    <div id="step-2" style="display:none;">
                        <div class="progress-container"><div class="progress-bar" style="width:20%"></div></div>
                        <div class="step-title">What best describes your current situation?</div>
                        <div class="option-card" data-group="situation" data-value="launching">Launching my first brand</div>
                        <div class="option-card" data-group="situation" data-value="scaling">Scaling an existing brand</div>
                        <div class="option-card" data-group="situation" data-value="merch">Producing merch for a company</div>
                        <div class="field btn">
                            <div class="buttons">
                                <button type="button" class="prev-btn" data-prev="1">Previous</button>
                                <button type="button" class="next-btn" data-next="3">Next</button>
                            </div>
                        </div>
                    </div>

                    {{-- Step 3 --}}
                    <div id="step-3" style="display:none;">
                        <div class="progress-container"><div class="progress-bar" style="width:40%"></div></div>
                        <div class="step-title">What's your planned production volume (per style)?</div>
                        <div class="option-card" data-group="production_volume" data-value="<100">&lt; 100</div>
                        <div class="option-card" data-group="production_volume" data-value="100-300">100 – 300</div>
                        <div class="option-card" data-group="production_volume" data-value="300-1000">300 – 1,000</div>
                        <div class="option-card" data-group="production_volume" data-value="1000+">1,000+</div>
                        <div class="field btn">
                            <div class="buttons">
                                <button type="button" class="prev-btn" data-prev="2">Previous</button>
                                <button type="button" class="next-btn" data-next="4">Next</button>
                            </div>
                        </div>
                    </div>

                    {{-- Step 4 --}}
                    <div id="step-4" style="display:none;">
                        <div class="progress-container"><div class="progress-bar" style="width:60%"></div></div>
                        <div class="step-title">How familiar are you with product design?</div>
                        <div class="option-card" data-group="design_familiarity" data-value="Beginner">Beginner</div>
                        <div class="option-card" data-group="design_familiarity" data-value="Intermediate">Intermediate</div>
                        <div class="option-card" data-group="design_familiarity" data-value="Expert">Expert</div>
                        <div class="field btn">
                            <div class="buttons">
                                <button type="button" class="prev-btn" data-prev="3">Previous</button>
                                <button type="button" class="next-btn" data-next="5">Next</button>
                            </div>
                        </div>
                    </div>

                    {{-- Step 5 --}}
                    <div id="step-5" style="display:none;">
                        <div class="progress-container"><div class="progress-bar" style="width:80%"></div></div>
                        <div class="step-title">Did you previously use PurlStudios?</div>
                        <div class="option-card" data-group="used_before" data-value="1">Yes</div>
                        <div class="option-card" data-group="used_before" data-value="0">No</div>
                        <div class="btn-cont2" style="margin-top:20px;">
                            <button type="submit" class="signup-btn" id="signup-submit">
                                Create Account
                            </button>
                        </div>
                    </div>

                </form>

                {{-- OTP form (step 6) --}}
                <form action="{{ route('verify.otp') }}" method="POST"
                      id="otp-form" data-turbo="false"
                      style="{{ session('verify_step') ? '' : 'display:none' }}">
                    @csrf

                    <div class="progress-container">
                        <div class="progress-bar" style="width:100%"></div>
                    </div>
                    <div class="step-title">Verify your email</div>

                    @if(session('success'))
                        <div class="alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->has('otp'))
                        <div class="alert-error">{{ $errors->first('otp') }}</div>
                    @endif

                    <p class="otp-info">
                        We sent a 6-digit code to your email address.<br>
                        Enter it below to activate your account.<br>
                        <small style="color:#aaa;">Expires in 3 minutes.</small>
                    </p>

                    <div class="field otp-field">
                        <input type="text" name="otp" maxlength="6"
                               placeholder="000000" required
                               autocomplete="one-time-code" inputmode="numeric">
                    </div>

                      {{-- Resend OTP --}}
    <div style="text-align:center;margin-top:15px;font-size:14px;">

        <span id="otp-countdown">
            Resend OTP available in 
            <span id="otp-timer">60</span>s
        </span>


        <button type="button"
                id="resend-otp-btn"
                style="
                display:none;
                background:none;
                border:none;
                color:#550273;
                cursor:pointer;
                font-size:14px;
                "
        >
            Resend OTP
        </button>

    </div>


                    <div class="btn-cont2" style="margin-top:20px;">
                        <button type="submit" class="signup-btn">Verify Email</button>
                    </div>
                </form>

            </div>{{-- end .signup-panel --}}
        </div>{{-- end .form-inner --}}
    </div>{{-- end .form-container --}}
</div>

{{-- end .wrapper --}}

<script>
    window.loginData = {
        activeTab: @json(old('_tab', 'login')),
        verifyStep: @json(session('verify_step', false))
    };
</script>

<script>
    window.routes = {
        checkEmail: "{{ route('check.email') }}",
        resendExistingOtp: "{{ route('resend.existing.otp') }}"
    };
</script>

@vite(['resources/js/login.js', 'resources/js/app.js'])
@vite(['resources/js/loginotp-resend.js', 'resources/js/app.js'])

</body>
</html>
