<turbo-frame id="billing-panel">

    <div class="billing-lock-wrap">
        <div class="billing-lock-card">
            <div class="billing-lock-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>

            <div class="billing-lock-title">Billing is locked</div>
            <div class="billing-lock-sub">Enter the 6-digit PIN to view billing and invoices.</div>

            <form id="billingUnlockForm" onsubmit="submitBillingUnlock(event)">
                <input
                    type="text"
                    inputmode="numeric"
                    autocomplete="off"
                    maxlength="6"
                    id="billingUnlockPin"
                    class="billing-lock-input"
                    placeholder="• • • • • •"
                    autofocus
                >
                <div class="billing-lock-msg" id="billingUnlockMsg"></div>
                <button type="submit" class="billing-lock-btn" id="billingUnlockBtn">Unlock</button>
            </form>
        </div>
    </div>

    <style>
        .billing-lock-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 60vh;
            padding: 24px 16px;
        }
        .billing-lock-card {
            background: #fff;
            border: 1px solid #eceaf5;
            border-radius: 16px;
            padding: 36px 32px;
            width: 100%;
            max-width: 360px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(20,10,60,.03);
        }
        .billing-lock-icon {
            width: 52px; height: 52px; border-radius: 50%;
            background: #f5f3fb; color: #5b2fd4;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 18px;
        }
        .billing-lock-title { font-weight: 700; font-size: 17px; color: #1c1830; }
        .billing-lock-sub { font-size: 13.5px; color: #8b87a0; margin-top: 6px; margin-bottom: 22px; }
        .billing-lock-input {
            width: 100%;
            text-align: center;
            font-size: 22px;
            letter-spacing: 10px;
            padding: 12px 14px;
            border: 1px solid #e6e3f1;
            border-radius: 10px;
            color: #1c1830;
            box-sizing: border-box;
        }
        .billing-lock-input:focus { outline: none; border-color: #5b2fd4; }
        .billing-lock-msg {
            font-size: 12.5px;
            min-height: 16px;
            margin-top: 10px;
            color: #d92d20;
        }
        .billing-lock-btn {
            margin-top: 10px;
            width: 100%;
            padding: 11px 18px;
            border-radius: 999px;
            border: none;
            background: #5b2fd4;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .billing-lock-btn:hover { background: #4d26b3; }
        .billing-lock-btn:disabled { opacity: .6; cursor: default; }
    </style>

    <script>
    function submitBillingUnlock(e) {
        e.preventDefault();

        const input = document.getElementById('billingUnlockPin');
        const msg   = document.getElementById('billingUnlockMsg');
        const btn   = document.getElementById('billingUnlockBtn');
        const pin   = input.value.trim();

        if (!/^\d{6}$/.test(pin)) {
            msg.textContent = 'Enter the 6-digit PIN.';
            return;
        }

        btn.disabled = true;
        msg.textContent = '';

        fetch("{{ route('dashboard.billing.unlock') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ pin }),
        })
        .then(res => res.json().then(body => ({ ok: res.ok, body })))
        .then(({ ok, body }) => {
            if (ok && body.ok) {
                const frame = document.getElementById('billing-panel');
                if (frame && typeof frame.reload === 'function') {
                    frame.reload();
                } else if (typeof window.loadBilling === 'function') {
                    window.loadBilling();
                }
                return;
            }
            msg.textContent = (body && body.message) || 'Incorrect PIN.';
            input.value = '';
            input.focus();
        })
        .catch(() => {
            msg.textContent = 'Something went wrong. Please try again.';
        })
        .finally(() => {
            btn.disabled = false;
        });
    }
    </script>

</turbo-frame>
