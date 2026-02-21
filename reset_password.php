<?php
$email = trim($_GET['email'] ?? '');
if (empty($email)) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password – DCSA Social</title>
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
        }
        .card-header { text-align: center; margin-bottom: 24px; }
        .card-header img { width: 60px; height: 60px; margin: 0 auto 12px; }
        .card-header h1 { font-size: 22px; font-weight: 800; color: #1c1e21; }
        .card-header p { font-size: 14px; color: #606770; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #606770;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: .5px;
        }
        .pass-wrap { position: relative; }
        .form-input {
            width: 100%;
            padding: 13px 44px 13px 16px;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
            font-family: inherit;
            transition: border-color .1s, box-shadow .1s;
        }
        .form-input:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 2px #e7f0ff;
        }
        .toggle-pass {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #606770; font-size: 16px;
        }
        .strength-bar {
            height: 4px; border-radius: 2px;
            background: #e4e6eb; margin-top: 6px;
            overflow: hidden;
        }
        .strength-fill { height: 100%; width: 0; transition: width .3s, background .3s; border-radius: 2px; }
        .strength-label { font-size: 11px; color: #606770; margin-top: 4px; }
        .btn-submit {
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
            margin-top: 8px;
        }
        .btn-submit:hover { background: #166fe5; }
        .btn-submit:disabled { opacity: .7; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <img src="Images/Logo.png" alt="DCSA" onerror="this.style.display='none'">
            <h1>Create New Password</h1>
            <p>For <strong><?= htmlspecialchars($email) ?></strong></p>
        </div>

        <form id="resetForm">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

            <div class="form-group">
                <label class="form-label">New Password</label>
                <div class="pass-wrap">
                    <input class="form-input" type="password" name="n_pass" id="n_pass"
                           placeholder="Enter new password" required minlength="6"
                           oninput="checkStrength(this.value)">
                    <button type="button" class="toggle-pass" onclick="toggleVis('n_pass', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                <div class="strength-label" id="strengthLabel"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <div class="pass-wrap">
                    <input class="form-input" type="password" name="c_pass" id="c_pass"
                           placeholder="Re-enter your password" required>
                    <button type="button" class="toggle-pass" onclick="toggleVis('c_pass', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit" id="btnReset">
                <i class="fa-solid fa-key"></i> Update Password
            </button>
        </form>
    </div>

    <script>
    function toggleVis(id, btn) {
        const inp = document.getElementById(id);
        const isPass = inp.type === 'password';
        inp.type = isPass ? 'text' : 'password';
        btn.innerHTML = `<i class="fa-solid ${isPass ? 'fa-eye-slash' : 'fa-eye'}"></i>`;
    }

    function checkStrength(val) {
        const fill  = document.getElementById('strengthFill');
        const label = document.getElementById('strengthLabel');
        let score = 0;
        if (val.length >= 6) score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const levels = [
            { pct: '0%',   color: '#e4e6eb', text: '' },
            { pct: '25%',  color: '#ef4444', text: 'Weak' },
            { pct: '50%',  color: '#f59e0b', text: 'Fair' },
            { pct: '75%',  color: '#3b82f6', text: 'Good' },
            { pct: '100%', color: '#22c55e', text: 'Strong' },
        ];
        const lv = levels[Math.min(score, 4)];
        fill.style.width     = lv.pct;
        fill.style.background = lv.color;
        label.textContent    = lv.text;
        label.style.color    = lv.color;
    }

    document.getElementById('resetForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const n = document.getElementById('n_pass').value;
        const c = document.getElementById('c_pass').value;

        if (n !== c) {
            Swal.fire({
                icon: 'error',
                title: 'Mismatch',
                text: 'Passwords do not match.',
                confirmButtonColor: '#1877f2'
            });
            return;
        }

        const btn = document.getElementById('btnReset');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Updating...';
        btn.disabled  = true;

        fetch('reset_password_action.php', {
            method: 'POST',
            body: new FormData(this)
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: '✅ Password Updated!',
                    text: 'You can now log in with your new password.',
                    confirmButtonColor: '#1877f2',
                    allowOutsideClick: false
                }).then(() => window.location.href = 'index.php');
            } else {
                Swal.fire('Error', data, 'error');
                btn.innerHTML = '<i class="fa-solid fa-key"></i> Update Password';
                btn.disabled  = false;
            }
        });
    });
    </script>
</body>
</html>