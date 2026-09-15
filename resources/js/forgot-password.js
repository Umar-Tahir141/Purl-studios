// ─────────────────────── Password match validation (step 3) ───────────────────────
const fpPassword = document.getElementById('fp-new-password');
const fpConfirm  = document.getElementById('fp-confirm-password');

function fpIsStrongPassword(val) {
    return val.length >= 8 && /[A-Z]/.test(val) && /[a-z]/.test(val) && /[0-9]/.test(val);
}

function fpSetError(wrapId, errId, message) {
    const wrap = document.getElementById(wrapId);
    const err = document.getElementById(errId);
    if (!wrap || !err) return;
    wrap.classList.add('has-error');
    wrap.classList.remove('is-valid');
    if (message) err.textContent = message;
    err.style.display = 'block';
}
function fpSetValid(wrapId) {
    const wrap = document.getElementById(wrapId);
    if (!wrap) return;
    wrap.classList.remove('has-error');
    wrap.classList.add('is-valid');
    const err = wrap.querySelector('.fp-field-error');
    if (err) err.style.display = 'none';
}
function fpClearState(wrapId) {
    const wrap = document.getElementById(wrapId);
    if (!wrap) return;
    wrap.classList.remove('has-error', 'is-valid');
    const err = wrap.querySelector('.fp-field-error');
    if (err) err.style.display = 'none';
}

if (fpPassword) {
    fpPassword.addEventListener('input', () => {
        if (!fpPassword.value) { fpClearState('fp-wrap-password'); return; }
        fpIsStrongPassword(fpPassword.value)
            ? fpSetValid('fp-wrap-password')
            : fpSetError('fp-wrap-password', 'fp-err-password', 'Min 8 characters with uppercase, lowercase and a number.');
        if (fpConfirm && fpConfirm.value) {
            fpPassword.value === fpConfirm.value
                ? fpSetValid('fp-wrap-confirm')
                : fpSetError('fp-wrap-confirm', 'fp-err-confirm', 'Passwords do not match.');
        }
    });
}
if (fpConfirm) {
    fpConfirm.addEventListener('input', () => {
        if (!fpConfirm.value) { fpClearState('fp-wrap-confirm'); return; }
        fpPassword.value === fpConfirm.value
            ? fpSetValid('fp-wrap-confirm')
            : fpSetError('fp-wrap-confirm', 'fp-err-confirm', 'Passwords do not match.');
    });
}

const fpPasswordForm = document.getElementById('fp-password-form');
if (fpPasswordForm) {
    fpPasswordForm.addEventListener('submit', (e) => {
        let valid = true;
        if (!fpIsStrongPassword(fpPassword.value)) {
            fpSetError('fp-wrap-password', 'fp-err-password', 'Min 8 characters with uppercase, lowercase and a number.');
            valid = false;
        }
        if (fpPassword.value !== fpConfirm.value) {
            fpSetError('fp-wrap-confirm', 'fp-err-confirm', 'Passwords do not match.');
            valid = false;
        }
        if (!valid) {
            e.preventDefault();
            return;
        }
        const btn = fpPasswordForm.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Please wait…'; }
    });
}

// ─────────────────────── OTP resend countdown (step 2) ───────────────────────
const fpResendBtn = document.getElementById('fp-resend-otp-btn');
const fpCountdownWrap = document.getElementById('fp-otp-countdown');
const fpTimerEl = document.getElementById('fp-otp-timer');
let fpCountdownInterval = null;

function fpShowResendNow() {
    clearInterval(fpCountdownInterval);
    if (fpCountdownWrap) fpCountdownWrap.style.display = 'none';
    if (fpResendBtn) fpResendBtn.style.display = 'inline';
}

// `seconds` comes from the server, which measures the cooldown from when a
// code was actually sent. Re-rendering the OTP step after a failed
// verification therefore no longer costs another full minute of waiting -
// that was what turned one expired code into an endless resend loop.
function fpStartCountdown(seconds) {
    if (!fpTimerEl) return;
    clearInterval(fpCountdownInterval);

    seconds = Number.isFinite(seconds) ? Math.ceil(seconds) : (window.fpData && window.fpData.cooldown) || 60;

    if (seconds <= 0) {
        fpShowResendNow();
        return;
    }

    fpTimerEl.textContent = seconds;
    if (fpCountdownWrap) fpCountdownWrap.style.display = 'inline';
    if (fpResendBtn) fpResendBtn.style.display = 'none';

    fpCountdownInterval = setInterval(() => {
        seconds--;
        if (fpTimerEl) fpTimerEl.textContent = seconds;
        if (seconds <= 0) {
            fpShowResendNow();
        }
    }, 1000);
}

if (window.fpData && window.fpData.resetStep === 'otp') {
    fpStartCountdown(window.fpData.resendAfter);
}

if (fpResendBtn) {
    fpResendBtn.addEventListener('click', async () => {
        fpResendBtn.disabled = true;
        fpResendBtn.textContent = 'Sending…';
        try {
            const res = await fetch(window.fpRoutes.resendOtp, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            });
            const data = await res.json();
            fpResendBtn.disabled = false;
            fpResendBtn.textContent = 'Resend Code';
            if (data.success) {
                fpStartCountdown(data.retry_after);
            } else if (res.status === 429 && data.retry_after) {
                // Server says the cooldown is still running - reflect it
                // rather than showing an alert the person cannot act on.
                fpStartCountdown(data.retry_after);
            } else {
                alert(data.message || 'Could not resend code. Please refresh and try again.');
            }
        } catch (e) {
            fpResendBtn.disabled = false;
            fpResendBtn.textContent = 'Resend Code';
            alert('Network error. Please try again.');
        }
    });
}

// ─────────────────────── Prevent double-submit (email + otp steps) ───────────────────────
['fp-email-form', 'fp-otp-form'].forEach(id => {
    const form = document.getElementById(id);
    if (!form) return;
    form.addEventListener('submit', () => {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Please wait…'; }
    });
});