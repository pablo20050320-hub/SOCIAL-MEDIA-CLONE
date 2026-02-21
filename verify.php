<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Account – DCSA Social</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,.1), 0 8px 16px rgba(0,0,0,.1);
            padding: 32px 28px;
            width: 100%;
            max-width: 420px;
            text-align: center;
        }
        .card img { width: 64px; height: 64px; margin: 0 auto 16px; }
        .card h1 { font-size: 22px; font-weight: 800; color: #1c1e21; margin-bottom: 8px; }
        .card p { font-size: 15px; color: #606770; margin-bottom: 28px; line-height: 1.4; }
        .email-highlight { color: #1877f2; font-weight: 700; }
        .otp-row {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-bottom: 24px;
        }
        .otp-box {
            width: 50px;
            height: 58px;
            border: 2px solid #dddfe2;
            border-radius: 8px;
            font-size: 26px;
            font-weight: 800;
            text-align: center;
            outline: none;
            color: #1c1e21;
            transition: border-color .15s, box-shadow .15s;
            font-family: inherit;
        }
        .otp-box:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 3px #e7f0ff;
        }
        .otp-box.filled { border-color: #1877f2; background: #f0f7ff; }
        .btn-verify {
            width: 100%;
            background: #1877f2;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 14px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s;
            font-family: inherit;
            margin-bottom: 16px;
        }
        .btn-verify:hover { background: #166fe5; }
        .btn-verify:disabled { opacity: .7; cursor: not-allowed; }
        .timer { font-size: 14px; color: #606770; margin-bottom: 12px; }
        .timer span { color: #1877f2; font-weight: 700; }
        .resend-btn {
            background: none;
            border: none;
            color: #1877f2;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            text-decoration: underline;
        }
        .resend-btn:disabled { color: #bcc0c4; text-decoration: none; cursor: not-allowed; }
        .back-link {
            display: block;
            margin-top: 16px;
            color: #606770;
            font-size: 14px;
            text-decoration: none;
        }
        .back-link:hover { color: #1877f2; }
    </style>
</head>
<body>
<?php
$email  = $_GET['email']  ?? '';
$action = $_GET['action'] ?? '';
?>
    <div class="card">
        <img src="Images/Logo.png" alt="DCSA" onerror="this.style.display='none'">
        <h1>Enter Verification Code</h1>
        <p>
            We sent a 6-digit code to<br>
            <?php if ($email): ?>
                <span class="email-highlight"><?= htmlspecialchars($email) ?></span>
            <?php else: ?>
                your Gmail address.
            <?php endif; ?>
        </p>

        <div class="otp-row" id="otpRow">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="0">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="1">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="2">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="3">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="4">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-box" data-index="5">
        </div>

        <div class="timer">Code expires in <span id="timerDisplay">10:00</span></div>

        <button class="btn-verify" id="btnVerify" onclick="doVerify()">
            <i class="fa-solid fa-check-circle"></i> Verify Account
        </button>

        <button class="resend-btn" id="btnResend" onclick="resendCode()" disabled>
            Resend Code
        </button>

        <a href="index.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Login
        </a>
    </div>

    <script>
    const email  = '<?= addslashes(htmlspecialchars($email)) ?>';
    const action = '<?= addslashes($action) ?>';
    const boxes  = document.querySelectorAll('.otp-box');

    // Auto-focus & navigation between boxes
    boxes.forEach((box, i) => {
        box.addEventListener('input', () => {
            box.value = box.value.replace(/\D/g, ''); // numbers only
            if (box.value) {
                box.classList.add('filled');
                if (i < 5) boxes[i + 1].focus();
            } else {
                box.classList.remove('filled');
            }
        });
        box.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !box.value && i > 0) {
                boxes[i - 1].focus();
                boxes[i - 1].classList.remove('filled');
            }
        });
        box.addEventListener('paste', (e) => {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            paste.split('').forEach((ch, idx) => {
                if (boxes[idx]) {
                    boxes[idx].value = ch;
                    boxes[idx].classList.add('filled');
                }
            });
            if (paste.length < 6) boxes[paste.length]?.focus();
            else boxes[5].focus();
        });
    });

    // Auto-focus first box
    boxes[0].focus();

    // Countdown timer (10 minutes)
    let secondsLeft = 600;
    const timerEl  = document.getElementById('timerDisplay');
    const resendBtn = document.getElementById('btnResend');

    const countdown = setInterval(() => {
        secondsLeft--;
        const m = Math.floor(secondsLeft / 60).toString().padStart(2, '0');
        const s = (secondsLeft % 60).toString().padStart(2, '0');
        timerEl.textContent = `${m}:${s}`;
        if (secondsLeft <= 0) {
            clearInterval(countdown);
            timerEl.textContent = 'Expired';
            timerEl.style.color = '#ef4444';
            resendBtn.disabled = false;
        }
    }, 1000);

    function doVerify() {
        let otp = '';
        boxes.forEach(b => otp += b.value);

        if (otp.length < 6) {
            Swal.fire({
                icon: 'warning',
                title: 'Incomplete',
                text: 'Please enter all 6 digits.',
                confirmButtonColor: '#1877f2'
            });
            return;
        }

        const btn = document.getElementById('btnVerify');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Verifying...';
        btn.disabled = true;

        fetch('verify_logic.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `email=${encodeURIComponent(email)}&otp=${encodeURIComponent(otp)}`
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === 'success') {
                clearInterval(countdown);
                const msg = (action === 'reset')
                    ? 'You can now create a new password.'
                    : 'Account verified! Waiting for Admin approval.';
                Swal.fire({
                    icon: 'success',
                    title: '✅ Verified!',
                    text: msg,
                    confirmButtonColor: '#1877f2',
                    allowOutsideClick: false
                }).then(() => {
                    if (action === 'reset') {
                        window.location.href = 'reset_password.php?email=' + encodeURIComponent(email);
                    } else {
                        window.location.href = 'index.php';
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Verification Failed',
                    text: data,
                    confirmButtonColor: '#1877f2'
                });
                boxes.forEach(b => { b.value = ''; b.classList.remove('filled'); });
                boxes[0].focus();
                btn.innerHTML = '<i class="fa-solid fa-check-circle"></i> Verify Account';
                btn.disabled = false;
            }
        });
    }

    function resendCode() {
        resendBtn.disabled = true;
        fetch('auth_action.php?action=forgot', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `email=${encodeURIComponent(email)}`
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === 'success') {
                Swal.fire({ icon: 'success', title: 'Code Resent!', text: 'Check your Gmail inbox.', confirmButtonColor: '#1877f2' });
                secondsLeft = 600;
                timerEl.style.color = '';
            } else {
                Swal.fire('Error', data, 'error');
                resendBtn.disabled = false;
            }
        });
    }
    </script>
</body>
</html>