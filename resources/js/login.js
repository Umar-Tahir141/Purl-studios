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

const activeTab = window.loginData?.activeTab ?? 'login';

if (activeTab === 'signup') {
    showSignup();
}

if (window.loginData?.verifyStep) {
    showSignup();
}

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
            const res = await fetch('/check-email', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ email: val }),
            });
            const data = await res.json();
            console.log("EMAIL CHECK RESPONSE:", data);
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
            const res = await fetch(window.routes.checkEmail, {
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

        const response = await fetch('/resend-existing-otp', {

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