<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PurlStudios</title>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8/dist/turbo.es2018.esm.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
        html,body{display:flex;height:100%;min-height:100%;width:100%;
            background:linear-gradient(90deg,#2B0138,#3D0150,#550273,#6D0394,#8A2BE2);
            justify-content:center;align-items:center;}
        ::selection{background:#550273;color:#fff;}

        .wrapper{max-height:100vh;overflow-y:auto;overflow-x:hidden;max-width:390px;
            background:#fff;padding:20px;border-radius:15px;
            box-shadow:0px 15px 20px rgba(0,0,0,.1);
            scrollbar-width:none;-ms-overflow-style:none;}
        .wrapper::-webkit-scrollbar{display:none;}

        .wrapper .title-text{display:flex;width:200%;}
        .wrapper .title{width:50%;font-size:20px;font-weight:600;text-align:center;
            transition:all .6s cubic-bezier(.68,-.55,.265,1.55);}

        .wrapper .slide-controls{position:relative;display:flex;height:50px;width:100%;
            overflow:hidden;margin:20px 0 20px 0;justify-content:space-between;
            border:1px solid lightgrey;border-radius:15px;}
        .slide-controls .slide{height:100%;width:100%;color:#fff;font-size:18px;font-weight:500;
            text-align:center;line-height:48px;cursor:pointer;z-index:1;transition:all .6s ease;}
        .slide-controls label.signup{color:#000;}
        .slide-controls .slider-tab{position:absolute;height:100%;width:50%;left:0;z-index:0;
            border-radius:15px;background:#550273;
            transition:all .6s cubic-bezier(.68,-.55,.265,1.55);}
        input[type="radio"]{display:none;}
        #signup:checked ~ .slider-tab{left:50%;}
        #signup:checked ~ label.signup{color:#fff;cursor:default;user-select:none;}
        #signup:checked ~ label.login{color:#000;}
        #login:checked ~ label.signup{color:#000;}
        #login:checked ~ label.login{cursor:default;user-select:none;}

        .wrapper .form-container{width:100%;overflow:hidden;}
        .form-container .form-inner{display:flex;width:200%;}

        .form-container .form-inner > form,
        .form-container .form-inner > .signup-panel {
            width:50%;flex-shrink:0;
            transition:all .6s cubic-bezier(.68,-.55,.265,1.55);
        }
        .signup-panel > form { width:100%; }

        .form-inner form .field{height:40px;width:100%;}
        .form-inner form .field input{height:100%;width:100%;outline:none;padding-left:15px;
            border-radius:8px;border:1px solid lightgrey;border-bottom-width:2px;
            font-size:14px;transition:all .3s ease;}
        .form-inner form .field input:focus{border-color:#550273;}
        .form-inner form .field input::placeholder{color:#999;transition:all .3s ease;}
        .name{display:flex;gap:10px;}
        .form-inner form .pass-link{margin-top:0;}
        .form-inner form .signup-link{text-align:center;margin-top:20px;font-size:15px;}
        .form-inner form .pass-link a,
        .form-inner form .signup-link a{color:#550273;text-decoration:none;font-size:15px;}
        .form-inner form .pass-link a:hover,
        .form-inner form .signup-link a:hover{text-decoration:underline;}

        .btn-cont{display:flex;flex-direction:row-reverse;justify-content:space-between;
            align-items:center;margin-top:20px;}
        .btn-cont2{display:flex;align-items:center;margin-top:20px;}

        .login-btn{z-index:1;position:relative;background:#550273;border:none;color:#fff;
            padding:0 24px;border-radius:8px;font-size:18px;font-weight:500;cursor:pointer;height:40px;}
        .signup-btn{width:100%;z-index:1;position:relative;background:#550273;border:none;
            color:#fff;border-radius:8px;font-size:18px;font-weight:500;cursor:pointer;height:40px;}

        .progress-container{width:100%;height:8px;background:#e5e5e5;border-radius:20px;
            margin-top:25px;margin-bottom:25px;overflow:hidden;}
        .progress-bar{height:100%;background:#550273;border-radius:20px;transition:.4s;}
        .step-title{font-size:18px;font-weight:600;margin-bottom:20px;color:#222;}

        .option-card{border:2px solid #ddd;border-radius:8px;padding:9px;text-align:center;
            margin-bottom:15px;cursor:pointer;transition:.3s;font-size:15px;}
        .option-card:hover,.option-card.active-option{border-color:#550273;background:#f8f1fb;}

        .buttons{display:flex;justify-content:space-between;}
        .prev-btn,.next-btn{padding:10px 20px;border:none;border-radius:15px;background:#550273;
            color:#fff;font-size:16px;cursor:pointer;}
        .field.btn{height:auto!important;}

        .google-login{width:100%;margin-top:20px;}
        .google-login a{text-decoration:none;color:#000;}
        .google-btn{width:100%;height:45px;border:1px solid #ddd;background:#fff;border-radius:8px;
            display:flex;align-items:center;justify-content:center;gap:10px;
            font-size:16px;font-weight:500;cursor:pointer;transition:.3s;}
        .google-btn:hover{border-color:#550273;background:#faf7fc;}
        .google-btn img{width:20px;height:20px;}

        .or-divider{display:flex;align-items:center;gap:15px;width:100%;margin-top:30px!important;}
        .or-divider span{flex:1;height:1px;background:#ccc;}
        .or-divider p{margin:0;color:#777;font-size:14px;}

        .logo{width:100%;max-width:100px;height:auto;}

        .alert-error{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;
            padding:10px 14px;border-radius:8px;font-size:13px;margin-top:12px;line-height:1.5;}
        .alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;
            padding:10px 14px;border-radius:8px;font-size:13px;margin-top:12px;line-height:1.5;}
        .alert-warning{
    background:#fffbeb;
    border:1px solid #facc15;
    color:#92400e;
    padding:10px 14px;
    border-radius:8px;
    font-size:13px;
    margin-top:12px;
    line-height:1.5;
}

.field-wrap.is-warning .field input{
    border-color:#eab308;
    background:#fffbeb;
}    

        /* Field-level inline errors */
       .field-wrap{margin-top:15px;}
.field-wrap .field{margin-top:0;}
.field-wrap .field-error{
    color:#dc2626;font-size:11px;margin-top:3px;padding-left:4px;
    display:none;
    min-height:16px;  /* reserves space so layout doesn't jump */
}
.field-wrap.has-error .field-error{ display:block; }

/* Name row: always reserve space for error text beneath each field
   so showing/hiding errors never shifts the brand field below */
#wrap-first,
#wrap-last {
    padding-bottom:18px;  /* enough room for the 11px error + margins */
}
#wrap-first.has-error,
#wrap-last.has-error {
    padding-bottom:0;     /* error text takes that space naturally now */
}
        .field-wrap.has-error .field input{ border-color:#dc2626; }
        .field-wrap.has-error .field-error{ display:block; }
        .field-wrap.is-valid .field input{ border-color:#16a34a; }

        .field input.is-invalid{border-color:#dc2626;}
        .login-btn:disabled,.signup-btn:disabled,.next-btn:disabled{opacity:.65;cursor:not-allowed;}
        .login-btn,.signup-btn,.next-btn,.prev-btn{transition:all .3s ease;}
        .login-btn:hover,.signup-btn:hover,.next-btn:hover,.prev-btn:hover{
            background:#6D0394;transform:translateY(-2px);
            box-shadow:0 5px 10px rgba(85,2,115,.2);}

        /* Checking spinner on email async validate */
        .checking-email{font-size:11px;color:#888;margin-top:3px;padding-left:4px;display:none;}

        .otp-info{font-size:14px;color:#666;margin-bottom:15px;line-height:1.6;}
        .otp-field input{letter-spacing:6px;font-size:20px;font-weight:600;text-align:center;}

        @media(max-width:600px){html,body{padding:0 10px;}}

        /* Push brand name field down to account for name error text space */
#wrap-brand {
    margin-top: 4px !important;
}
    </style>
</head>
<body>
<div class="wrapper">
    <div class="title-text">
        <div class="title login">
            <img src="{{ asset('images/logo-purple.png') }}" alt="PurlStudios" class="logo">
        </div>
        <div class="title signup">
            <img src="{{ asset('images/logo-purple.png') }}" alt="PurlStudios" class="logo">
        </div>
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
                  class="login" id="login-form">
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
                      style="{{ session('verify_step') ? 'display:none' : '' }}">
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
                      id="otp-form"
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
</div>{{-- end .wrapper --}}

<script>
// ─────────────────────────────── Tab switching ────────────────────────────────
const loginText   = document.querySelector('.title-text .login');
const loginForm   = document.querySelector('form.login');
const loginLabel  = document.querySelector('label.login');
const signupLabel = document.querySelector('label.signup');
const goSignup    = document.getElementById('go-signup');

function showSignup() {
    loginForm.style.marginLeft = '-50%';
    loginText.style.marginLeft = '-50%';
    document.getElementById('signup').checked = true;
}
function showLogin() {
    loginForm.style.marginLeft = '0%';
    loginText.style.marginLeft = '0%';
    document.getElementById('login').checked = true;
}

signupLabel.addEventListener('click', showSignup);
loginLabel.addEventListener('click',  showLogin);
if (goSignup) goSignup.addEventListener('click', e => { e.preventDefault(); showSignup(); });

const activeTab = '{{ old("_tab", "login") }}';
if (activeTab === 'signup') showSignup();
@if(session('verify_step')) showSignup(); @endif

// ─────────────────────────────── Wizard steps ────────────────────────────────
let currentStep = 1;

function goToStep(n) {
    for (let i = 1; i <= 5; i++) {
        const el = document.getElementById(`step-${i}`);
        if (el) el.style.display = 'none';
    }
    const target = document.getElementById(`step-${n}`);
    if (target) target.style.display = 'block';
    currentStep = n;
    document.querySelector('.wrapper').scrollTop = 0;
}

// Steps 2–5 delegated next/prev (no validation needed there)
const signupForm = document.getElementById('signup-form');
if (signupForm) {
    signupForm.addEventListener('click', e => {
        if (e.target.matches('.next-btn[data-next]')) {
            goToStep(parseInt(e.target.dataset.next));
        }
        if (e.target.matches('.prev-btn[data-prev]')) {
            goToStep(parseInt(e.target.dataset.prev));
        }
    });
}

// ─────────────────────────────── Option cards ────────────────────────────────
const hiddenMap = {
    situation:          'h_situation',
    production_volume:  'h_production_volume',
    design_familiarity: 'h_design_familiarity',
    used_before:        'h_used_before',
};
document.querySelectorAll('.option-card').forEach(card => {
    card.addEventListener('click', () => {
        const group = card.dataset.group;
        document.querySelectorAll(`.option-card[data-group="${group}"]`)
                .forEach(c => c.classList.remove('active-option'));
        card.classList.add('active-option');
        const hid = hiddenMap[group];
        if (hid) document.getElementById(hid).value = card.dataset.value;
    });
});

// ─────────────────────── Step 1 validation helpers ───────────────────────────

function setError(wrapId, errId, message) {
    const wrap = document.getElementById(wrapId);
    const err  = document.getElementById(errId);
    wrap.classList.add('has-error');
    wrap.classList.remove('is-valid');
    if (message) err.textContent = message;
    err.style.display = 'block';
}

function setValid(wrapId) {
    const wrap = document.getElementById(wrapId);
    wrap.classList.remove('has-error');
    wrap.classList.add('is-valid');
    const err = wrap.querySelector('.field-error');
    if (err) err.style.display = 'none';
}

function setWarning(wrapId,message){

    const wrap=document.getElementById(wrapId);

    wrap.classList.remove('has-error');
    wrap.classList.remove('is-valid');

    wrap.classList.add('is-warning');

    document.getElementById('email-warning').innerText=message;
    document.getElementById('email-warning').style.display='block';

}

function clearState(wrapId) {
    const wrap = document.getElementById(wrapId);
    wrap.classList.remove(
    'has-error',
    'is-valid',
    'is-warning'
);

document.getElementById('email-warning').style.display='none';
    const err = wrap.querySelector('.field-error');
    if (err) err.style.display = 'none';
}

function isValidEmail(val) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim());
}

function isStrongPassword(val) {
    // min 8 chars, at least one uppercase, one lowercase, one digit
    return val.length >= 8
        && /[A-Z]/.test(val)
        && /[a-z]/.test(val)
        && /[0-9]/.test(val);
}

// ─────────────────────── Real-time field feedback ────────────────────────────

const regEmail    = document.getElementById('reg-email');
const regFirst    = document.getElementById('reg-first');
const regLast     = document.getElementById('reg-last');
const regBrand    = document.getElementById('reg-brand');
const regPassword = document.getElementById('reg-password');
const regConfirm  = document.getElementById('reg-confirm');

// Email — validate format on blur, async uniqueness check on blur
let emailCheckTimer = null;
let emailIsUnique   = null;   // null=unchecked, true=ok, false=taken
let emailNeedsVerification = false;

regEmail && regEmail.addEventListener('input', () => {
    emailIsUnique = null;   // reset on every keystroke
    clearState('wrap-email');
    document.getElementById('email-checking').style.display = 'none';
});

regEmail && regEmail.addEventListener('blur', () => {
    const val = regEmail.value.trim();
    if (!val) { setError('wrap-email', 'err-email', 'Email is required.'); return; }
    if (!isValidEmail(val)) { setError('wrap-email', 'err-email', 'Please enter a valid email address.'); return; }

    // Async uniqueness check
    document.getElementById('email-checking').style.display = 'block';
    clearState('wrap-email');

    clearTimeout(emailCheckTimer);
    emailCheckTimer = setTimeout(async () => {
        try {
            const res = await fetch('{{ route("check.email") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ email: val }),
            });
            const data = await res.json();
            document.getElementById('email-checking').style.display = 'none';
          if(data.exists && data.confirmed){

    emailIsUnique = false;

    setError(
        'wrap-email',
        'err-email',
        'An account with this email already exists.'
    );

}
else if(data.exists && !data.confirmed){

    emailIsUnique = "unconfirmed";

    setWarning(
        'wrap-email',
        "This email was registered before but wasn't verified. Continue to verify your email."
    );

}
else{

    emailIsUnique = true;

    setValid('wrap-email');

}
        } catch {
            document.getElementById('email-checking').style.display = 'none';
            emailIsUnique = true; // can't check — let server catch it
        }
    }, 500);
});

regFirst && regFirst.addEventListener('blur', () => {
    regFirst.value.trim() ? setValid('wrap-first') : setError('wrap-first', 'err-first', 'First name is required.');
});
regFirst && regFirst.addEventListener('input', () => clearState('wrap-first'));

regLast && regLast.addEventListener('blur', () => {
    regLast.value.trim() ? setValid('wrap-last') : setError('wrap-last', 'err-last', 'Last name is required.');
});
regLast && regLast.addEventListener('input', () => clearState('wrap-last'));

regBrand && regBrand.addEventListener('blur', () => {
    regBrand.value.trim() ? setValid('wrap-brand') : setError('wrap-brand', 'err-brand', 'Brand / company name is required.');
});
regBrand && regBrand.addEventListener('input', () => clearState('wrap-brand'));

regPassword && regPassword.addEventListener('input', () => {
    if (!regPassword.value) { clearState('wrap-password'); return; }
    isStrongPassword(regPassword.value)
        ? setValid('wrap-password')
        : setError('wrap-password', 'err-password', 'Min 8 characters with uppercase, lowercase and a number.');
    // Re-check confirm if already filled
    if (regConfirm && regConfirm.value) {
        regPassword.value === regConfirm.value
            ? setValid('wrap-confirm')
            : setError('wrap-confirm', 'err-confirm', 'Passwords do not match.');
    }
});

regConfirm && regConfirm.addEventListener('input', () => {
    if (!regConfirm.value) { clearState('wrap-confirm'); return; }
    regPassword.value === regConfirm.value
        ? setValid('wrap-confirm')
        : setError('wrap-confirm', 'err-confirm', 'Passwords do not match.');
});

// ─────────────────────── IS CONFIRMED EMAIL CHECK ──────────────────────────────



// ─────────────────────── Step 1 Next button ──────────────────────────────────

document.getElementById('step1-next') && document.getElementById('step1-next').addEventListener('click', async () => {
    let valid = true;

    // Email
    const emailVal = regEmail.value.trim();
    if (!emailVal) {
        setError('wrap-email', 'err-email', 'Email is required.'); valid = false;
    } else if (!isValidEmail(emailVal)) {
        setError('wrap-email', 'err-email', 'Please enter a valid email address.'); valid = false;
    }

    else if(emailIsUnique === "unconfirmed"){

    emailNeedsVerification = true;

}

    else if (emailIsUnique === false) {
        setError('wrap-email', 'err-email', 'An account with this email already exists.'); valid = false;
    } else if (emailIsUnique === null) {
        // hasn't been checked yet — check now
        try {
            document.getElementById('email-checking').style.display = 'block';
            const res = await fetch('{{ route("check.email") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ email: emailVal }),
            });
            const data = await res.json();
            document.getElementById('email-checking').style.display = 'none';
           if(data.exists && data.confirmed){

    emailIsUnique = false;
    emailNeedsVerification = false;

    setError(
        'wrap-email',
        'err-email',
        'An account with this email already exists.'
    );

}
else if(data.exists && !data.confirmed){

    emailIsUnique = "unconfirmed";
    emailNeedsVerification = true;

    const wrap = document.getElementById('wrap-email');

    wrap.classList.remove('has-error');
    wrap.classList.remove('is-valid');

    wrap.classList.add('is-warning');

    document.getElementById('err-email').textContent =
        'This email was registered before but not verified. Click Next to receive a new OTP.';

    document.getElementById('err-email').style.display = 'block';
}
else {

    emailIsUnique = true;
    emailNeedsVerification = false;

    setValid('wrap-email');
}
        } catch {
            document.getElementById('email-checking').style.display = 'none';
        }
    }

    // First name
    if (!regFirst.value.trim()) {
        setError('wrap-first', 'err-first', 'First name is required.'); valid = false;
    } else { setValid('wrap-first'); }

    // Last name
    if (!regLast.value.trim()) {
        setError('wrap-last', 'err-last', 'Last name is required.'); valid = false;
    } else { setValid('wrap-last'); }

    // Brand name
    if (!regBrand.value.trim()) {
        setError('wrap-brand', 'err-brand', 'Brand / company name is required.'); valid = false;
    } else { setValid('wrap-brand'); }

    // Password
    if (!regPassword.value) {
        setError('wrap-password', 'err-password', 'Password is required.'); valid = false;
    } else if (!isStrongPassword(regPassword.value)) {
        setError('wrap-password', 'err-password', 'Min 8 characters with uppercase, lowercase and a number.'); valid = false;
    } else { setValid('wrap-password'); }

    // Confirm
    if (!regConfirm.value) {
        setError('wrap-confirm', 'err-confirm', 'Please confirm your password.'); valid = false;
    } else if (regPassword.value !== regConfirm.value) {
        setError('wrap-confirm', 'err-confirm', 'Passwords do not match.'); valid = false;
    } else { setValid('wrap-confirm'); }

    if(valid){

    // unverified existing email
   if(emailIsUnique === "unconfirmed"){

    const nextBtn = document.getElementById('step1-next');

    // Disable button and show sending status
    nextBtn.disabled = true;
    nextBtn.textContent = "Sending OTP...";


    try {

        const response = await fetch('{{ route("resend.existing.otp") }}', {

            method:'POST',

            headers:{
                'Content-Type':'application/json',
                'Accept':'application/json',
                'X-CSRF-TOKEN':
                document.querySelector('meta[name="csrf-token"]').content
            },

            body:JSON.stringify({
                email: emailVal
            })

        });


        const data = await response.json();

        console.log("OTP resend response:", data);


        if(data.success){

            nextBtn.textContent = "OTP Sent";


            setTimeout(() => {

                document.getElementById('signup-form').style.display='none';

                document.getElementById('otp-form').style.display='block';

                document.querySelector('.wrapper').scrollTop = 0;

            }, 500);


            return;
        }


        // if backend returns failure
        nextBtn.disabled = false;
        nextBtn.textContent = "Next";


    } catch(error){

        console.error("OTP ERROR:", error);

        nextBtn.disabled = false;
        nextBtn.textContent = "Next";

    }


    return;
}


    // normal new signup
    goToStep(2);

}
});

// ─────────────────────── Prevent double-submit ───────────────────────────────
['login-form', 'signup-form', 'otp-form'].forEach(id => {
    const form = document.getElementById(id);
    if (!form) return;
    form.addEventListener('submit', () => {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Please wait…'; }
    });
});
</script>
<!--OTP RESEND SCRIPT-->
<script>
    // =============================
// OTP RESEND TIMER
// =============================

document.addEventListener("DOMContentLoaded", function () {

    const timerElement = document.getElementById("otp-timer");
    const countdownText = document.getElementById("otp-countdown");
    const resendButton = document.getElementById("resend-otp-btn");


    if (!timerElement || !resendButton) {
        return;
    }


    let seconds = 60;


    function startTimer(){

        seconds = 60;

        countdownText.style.display = "inline";
        resendButton.style.display = "none";


        let timer = setInterval(function(){

            seconds--;

            timerElement.textContent = seconds;


            if(seconds <= 0){

                clearInterval(timer);

                countdownText.style.display = "none";
                resendButton.style.display = "inline-block";

            }


        },1000);

    }


    startTimer();



    resendButton.addEventListener("click", async function(){


        resendButton.disabled = true;
        resendButton.textContent = "Sending...";


        try {

            const response = await fetch("{{ route('resend.otp') }}", {

                method:"POST",

                headers:{
                    "X-CSRF-TOKEN":
                    document.querySelector('meta[name="csrf-token"]').content,

                    "Accept":"application/json"
                }

            });


            if(response.ok){

                alert("New OTP sent successfully.");

                resendButton.disabled = false;
                resendButton.textContent="Resend OTP";

                startTimer();

            }
            else{

                throw new Error();

            }


        } catch(error){

            alert("Failed to resend OTP.");

            resendButton.disabled=false;
            resendButton.textContent="Resend OTP";

        }


    });


});
</script>
</body>
</html>
