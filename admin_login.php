<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – DCSA Social</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{background:#f0f2f5;font-family:'Segoe UI',Helvetica,Arial,sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;}
        .card{background:#fff;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,.1),0 8px 16px rgba(0,0,0,.1);padding:28px 24px;width:100%;max-width:396px;margin:20px;}
        h1{font-size:24px;font-weight:800;color:#1c1e21;text-align:center;margin-bottom:4px;}
        .sub{text-align:center;color:#ef4444;font-size:13px;font-weight:700;text-transform:uppercase;margin-bottom:20px;}
        input{width:100%;padding:14px 16px;border:1px solid #dddfe2;border-radius:6px;font-size:17px;outline:none;margin-bottom:12px;transition:border .15s;}
        input:focus{border-color:#1877f2;box-shadow:0 0 0 2px #e7f0ff;}
        .btn{background:#1877f2;color:#fff;width:100%;padding:14px;border-radius:6px;font-size:20px;font-weight:700;border:none;cursor:pointer;transition:background .15s;}
        .btn:hover{background:#166fe5;}
        .btn:disabled{opacity:.7;cursor:not-allowed;}
        .back{display:block;text-align:center;margin-top:16px;color:#1877f2;font-size:14px;text-decoration:none;}
        .back:hover{text-decoration:underline;}
        .logo-wrap{text-align:center;margin-bottom:20px;}
    </style>
</head>
<body>
    <div class="card">
        <div class="logo-wrap">
            <img src="Images/Logo.png" style="width:72px;height:72px;" onerror="this.style.display='none'">
        </div>
        <h1>Admin Login</h1>
        <p class="sub">Authorized Access Only</p>
        <form id="adminForm">
            <input type="email" name="email" placeholder="Admin Email" required autocomplete="email">
            <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
            <button type="submit" class="btn" id="btnSubmit">Log In to Dashboard</button>
        </form>
        <a href="index.php" class="back">← Back to Main Login</a>
    </div>
    <script>
    document.getElementById('adminForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmit');
        btn.textContent = 'Authenticating...'; btn.disabled = true;
        fetch('auth_action.php?action=admin_login', { method:'POST', body:new FormData(this) })
            .then(r => r.text()).then(d => {
                if (d.trim() === 'success') { window.location.href = 'admin_dashboard.php'; }
                else {
                    Swal.fire({ icon:'error', title:'Access Denied', text:d.replace('Error: ',''), confirmButtonColor:'#1877f2' });
                    btn.textContent = 'Log In to Dashboard'; btn.disabled = false;
                }
            }).catch(()=>{ Swal.fire('Error','Connection failed.','error'); btn.textContent='Log In to Dashboard'; btn.disabled=false; });
    });
    </script>
</body>
</html>