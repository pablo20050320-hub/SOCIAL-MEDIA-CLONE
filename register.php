<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account – DCSA Social</title>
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
            padding: 24px;
            width: 100%;
            max-width: 432px;
        }
        .card-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #dadde1;
        }
        .card-header img { width: 60px; height: 60px; margin: 0 auto 10px; }
        .card-header h1 { font-size: 24px; font-weight: 800; color: #1c1e21; }
        .card-header p { font-size: 15px; color: #606770; margin-top: 4px; }
        .form-group { margin-bottom: 12px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #606770;
            text-transform: uppercase;
            margin-bottom: 4px;
            letter-spacing: .5px;
        }
        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
            font-family: inherit;
            transition: border-color .1s, box-shadow .1s;
            background: #fff;
        }
        .form-input:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 2px #e7f0ff;
        }
        .form-select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
            font-family: inherit;
            background: #fff;
            cursor: pointer;
        }
        .notice {
            background: #fff8e1;
            border: 1px solid #ffc107;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 13px;
            color: #7a5c00;
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .notice i { margin-top: 2px; flex-shrink: 0; }
        .btn-submit {
            width: 100%;
            background: #42b72a;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 14px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: background .15s;
            font-family: inherit;
        }
        .btn-submit:hover { background: #36a420; }
        .btn-submit:disabled { opacity: .7; cursor: not-allowed; }
        .login-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            color: #1877f2;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
        .login-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <img src="Images/Logo.png" alt="DCSA" onerror="this.style.display='none'">
            <h1>Create Account</h1>
            <p>Join the DCSA Social community</p>
        </div>

        <div class="notice">
            <i class="fa-solid fa-circle-info" style="color:#f59e0b;"></i>
            <span>After registration, an <strong>Admin must approve</strong> your account before you can log in.</span>
        </div>

        <form id="regForm">
            <div class="form-group">
                <label class="form-label">Student / Faculty ID Number</label>
                <input class="form-input" type="text" name="student_no"
                       placeholder="e.g. 2024-0001" required>
            </div>

            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input class="form-input" type="text" name="username"
                       placeholder="Your complete name" required>
            </div>

            <div class="form-group">
                <label class="form-label">Account Role</label>
                <select class="form-select" name="role" required>
                    <option value="" disabled selected>Select your role</option>
                    <option value="student">Student</option>
                    <option value="faculty">Faculty</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Gmail Address</label>
                <input class="form-input" type="email" name="email" id="emailField"
                       placeholder="yourname@gmail.com" required>
            </div>

            <div class="form-group">
                <label class="form-label">Password (min. 6 characters)</label>
                <input class="form-input" type="password" name="password"
                       placeholder="Create a strong password" required minlength="6">
            </div>

            <button type="submit" class="btn-submit" id="btnReg">
                <i class="fa-solid fa-envelope"></i> Get Verification Code
            </button>
        </form>

        <a href="index.php" class="login-link">
            <i class="fa-solid fa-arrow-left"></i> Already have an account? Log In
        </a>
    </div>

    <script>
    document.getElementById('regForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnReg');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';
        btn.disabled = true;

        fetch('auth_action.php?action=register', {
            method: 'POST',
            body: new FormData(this)
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: '📧 Code Sent!',
                    text: 'Check your Gmail inbox for the 6-digit verification code.',
                    confirmButtonColor: '#1877f2',
                    allowOutsideClick: false
                }).then(() => {
                    const email = document.getElementById('emailField').value;
                    window.location.href = 'verify.php?email=' + encodeURIComponent(email);
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Registration Failed',
                    text: data.replace('Error: ', ''),
                    confirmButtonColor: '#1877f2'
                });
                btn.innerHTML = '<i class="fa-solid fa-envelope"></i> Get Verification Code';
                btn.disabled = false;
            }
        })
        .catch(() => {
            Swal.fire('Error', 'Connection failed.', 'error');
            btn.innerHTML = '<i class="fa-solid fa-envelope"></i> Get Verification Code';
            btn.disabled = false;
        });
    });
    </script>
</body>
</html>