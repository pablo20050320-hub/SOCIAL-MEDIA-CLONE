<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password – DCSA Social</title>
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
        .card p { font-size: 15px; color: #606770; margin-bottom: 24px; line-height: 1.5; }
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            font-size: 17px;
            outline: none;
            margin-bottom: 12px;
            font-family: inherit;
            text-align: left;
            transition: border-color .1s, box-shadow .1s;
        }
        .form-input:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 2px #e7f0ff;
        }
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
            margin-bottom: 16px;
        }
        .btn-submit:hover { background: #166fe5; }
        .btn-submit:disabled { opacity: .7; cursor: not-allowed; }
        .divider { border: none; border-top: 1px solid #dadde1; margin: 20px 0; }
        .back-link {
            color: #1877f2;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
        .back-link:hover { text-decoration: underline; }
        .icon-circle {
            width: 64px; height: 64px;
            background: #e7f0ff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            font-size: 28px;
            color: #1877f2;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-circle">
            <i class="fa-solid fa-lock-open"></i>
        </div>
        <h1>Forgot Password?</h1>
        <p>Enter your registered Gmail address and we'll send you a password reset code.</p>

        <form id="forgotForm">
            <input class="form-input" type="email" name="email" id="emailField"
                   placeholder="yourname@gmail.com" required autocomplete="email">
            <button type="submit" class="btn-submit" id="btnSend">
                <i class="fa-solid fa-paper-plane"></i> Send Reset Code
            </button>
        </form>

        <hr class="divider">
        <a href="index.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Login
        </a>
    </div>

    <script>
    document.getElementById('forgotForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSend');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
        btn.disabled = true;

        fetch('auth_action.php?action=forgot', {
            method: 'POST',
            body: new FormData(this)
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === 'success') {
                const email = document.getElementById('emailField').value;
                Swal.fire({
                    icon: 'success',
                    title: '📧 Code Sent!',
                    text: 'Check your Gmail for the 6-digit reset code.',
                    confirmButtonColor: '#1877f2',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = 'verify.php?email=' + encodeURIComponent(email) + '&action=reset';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: data.replace('Error: ', ''),
                    confirmButtonColor: '#1877f2'
                });
                btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Reset Code';
                btn.disabled = false;
            }
        })
        .catch(() => {
            Swal.fire('Error', 'Connection failed.', 'error');
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Reset Code';
            btn.disabled = false;
        });
    });
    </script>
</body>
</html>