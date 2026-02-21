<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DCSA Social – Login</title>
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
            flex-direction: column;
        }
        .main-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .login-container {
            display: flex;
            align-items: center;
            gap: 40px;
            max-width: 980px;
            width: 100%;
        }
        /* LEFT */
        .brand-side { flex: 1; padding: 20px 0; }
        .brand-logo { width: 72px; height: 72px; margin-bottom: 8px; }
        .brand-name {
            font-size: 42px;
            font-weight: 900;
            color: #1877f2;
            line-height: 1;
            letter-spacing: -1px;
        }
        .brand-sub {
            font-size: 22px;
            color: #1c1e21;
            font-weight: 400;
            margin-top: 12px;
            line-height: 1.4;
            max-width: 380px;
        }
        /* RIGHT */
        .login-card {
            width: 396px;
            flex-shrink: 0;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,.1), 0 8px 16px rgba(0,0,0,.1);
            padding: 20px;
        }
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            font-size: 17px;
            outline: none;
            margin-bottom: 12px;
            font-family: inherit;
            transition: border-color .1s, box-shadow .1s;
        }
        .form-input:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 2px #e7f0ff;
        }
        .btn-login {
            width: 100%;
            background: #1877f2;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 14px;
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s;
            font-family: inherit;
        }
        .btn-login:hover { background: #166fe5; }
        .btn-login:disabled { opacity: .7; cursor: not-allowed; }
        .divider {
            border: none;
            border-top: 1px solid #dadde1;
            margin: 20px 0;
        }
        .btn-create {
            display: block;
            background: #42b72a;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 14px 24px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            margin: 0 auto;
            transition: background .15s;
            font-family: inherit;
        }
        .btn-create:hover { background: #36a420; }
        .forgot-link {
            display: block;
            text-align: center;
            color: #1877f2;
            font-size: 14px;
            text-decoration: none;
            margin-top: 16px;
        }
        .forgot-link:hover { text-decoration: underline; }
        .footer-text {
            text-align: center;
            padding: 24px;
            font-size: 13px;
            color: #737373;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .login-container { flex-direction: column; align-items: center; gap: 20px; }
            .brand-side { text-align: center; }
            .brand-sub { margin: 12px auto 0; }
            .login-card { width: 100%; max-width: 396px; }
            .brand-name { font-size: 32px; }
            .brand-sub { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="main-wrap">
        <div class="login-container">

            <!-- LEFT: BRAND -->
            <div class="brand-side">
                <img src="Images/Logo.png" class="brand-logo" alt="DCSA Logo"
                     onerror="this.style.display='none'">
                <div class="brand-name">DCSA Social</div>
                <p class="brand-sub">
                    Connect with scholars and faculty of the Department of Computer Science &amp; Applications.
                </p>
            </div>

            <!-- RIGHT: LOGIN FORM -->
            <div class="login-card">
                <form id="loginForm">
                    <input class="form-input" type="email" name="email"
                           placeholder="Email address" required autocomplete="email">
                    <input class="form-input" type="password" name="password"
                           placeholder="Password" required autocomplete="current-password">
                    <button type="submit" class="btn-login" id="btnLogin">Log In</button>
                </form>

                <a href="forgot_password.php" class="forgot-link">Forgot password?</a>

                <hr class="divider">

                <button class="btn-create" onclick="window.location.href='register.php'">
                    Create new account
                </button>

                <p style="text-align:center;margin-top:20px;font-size:13px;color:#606770;">
                    For admin access: <a href="admin_login.php" style="color:#1877f2;font-weight:600;">Admin Portal</a>
                </p>
            </div>

        </div>
    </div>

    <div class="footer-text">
        <strong>DCSA Social</strong> &copy; <?= date('Y') ?> &nbsp;·&nbsp; Department of Computer Science &amp; Applications
    </div>

    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnLogin');
        btn.textContent = 'Logging in...';
        btn.disabled = true;

        fetch('auth_action.php?action=login', {
            method: 'POST',
            body: new FormData(this)
        })
        .then(res => res.text())
        .then(data => {
            const d = data.trim();
            if (d === 'not_verified') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Email Not Verified',
                    text: 'Please verify your email first.',
                    confirmButtonColor: '#1877f2'
                }).then(() => {
                    const email = this.email.value;
                    window.location.href = 'verify.php?email=' + encodeURIComponent(email);
                });
            } else if (d.startsWith('success|')) {
                const role = d.split('|')[1];
                window.location.href = role === 'faculty' ? 'faculty_home.php' : 'home.php';
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: d.replace('Error: ', ''),
                    confirmButtonColor: '#1877f2'
                });
                btn.textContent = 'Log In';
                btn.disabled = false;
            }
        })
        .catch(() => {
            Swal.fire('Error', 'Connection failed. Please try again.', 'error');
            btn.textContent = 'Log In';
            btn.disabled = false;
        });
    });
    </script>
</body>
</html>