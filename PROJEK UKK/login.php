<?php
require_once 'config/database.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$selected_role = isset($_POST['role']) ? $_POST['role'] : 'admin';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Query login dengan role filter
    $query = "SELECT * FROM users WHERE username = '$username' AND password = MD5('$password') AND role = '$role'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        
        // Redirect berdasarkan role
        if ($user['role'] == 'admin') {
            redirect('admin/index.php');
        } else {
            redirect('dashboard.php');
        }
    } else {
        $error = 'Username atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Aplikasi Kasir</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #5d3a1a 0%, #8b5a2b 50%, #c49a6c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Background pattern */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
        }
        
        .login-container {
            max-width: 450px;
            width: 100%;
            background: #fff;
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            overflow: hidden;
            animation: slideUp 0.5s ease;
            position: relative;
            z-index: 1;
        }
        
        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .login-header {
            background: linear-gradient(135deg, #5d3a1a 0%, #8b5a2b 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        
        .login-header h2 {
            color: #f5e6d3;
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .login-header p {
            color: #c49a6c;
            font-size: 14px;
        }
        
        .login-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 30px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .login-body {
            padding: 40px 30px;
            background: #fff;
        }
        
        /* Role toggle buttons */
        .role-toggle {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            background: #f5e6d3;
            padding: 8px;
            border-radius: 60px;
        }
        
        .role-btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
            color: #5d3a1a;
            position: relative;
            overflow: hidden;
        }
        
        .role-btn.active {
            background: linear-gradient(135deg, #5d3a1a 0%, #8b5a2b 100%);
            color: white;
            box-shadow: 0 4px 10px rgba(93, 58, 26, 0.3);
        }
        
        .role-btn:not(.active):hover {
            background: #e6ccb3;
            transform: translateY(-2px);
        }
        
        .role-btn i {
            margin-right: 8px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #5d3a1a;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group label i {
            margin-right: 5px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e6ccb3;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fef9f0;
            color: #5d3a1a;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #c49a6c;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(196, 154, 108, 0.1);
        }
        
        .form-group input:hover {
            border-color: #c49a6c;
        }
        
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #5d3a1a 0%, #8b5a2b 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(93, 58, 26, 0.3);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .error {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            color: #b53b2c;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #f44336;
            font-size: 14px;
            font-weight: 500;
            animation: shake 0.3s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .demo-info {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e6ccb3;
            text-align: center;
        }
        
        .demo-info p {
            color: #8b5a2b;
            font-size: 12px;
            margin: 5px 0;
        }
        
        .demo-info p:first-child {
            font-weight: 600;
            color: #5d3a1a;
            margin-bottom: 10px;
        }
        
        .demo-credentials {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        
        .demo-badge {
            background: #f5e6d3;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            color: #5d3a1a;
        }
        
        .demo-badge strong {
            color: #8b5a2b;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-body {
                padding: 30px 20px;
            }
            
            .login-header {
                padding: 30px 20px;
            }
            
            .login-header h2 {
                font-size: 26px;
            }
            
            .role-toggle {
                gap: 10px;
            }
            
            .role-btn {
                padding: 10px;
                font-size: 14px;
            }
            
            .demo-credentials {
                flex-direction: column;
                gap: 8px;
            }
        }
        
        /* Icon styling */
        .coffee-icon {
            text-align: center;
            margin-bottom: 15px;
            font-size: 48px;
        }
        
        /* Input group with icon */
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #c49a6c;
        }
        
        .input-icon input {
            padding-left: 45px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="coffee-icon">☕</div>
            <h2>Aplikasi Kasir</h2>
            <p>Silakan login untuk melanjutkan</p>
        </div>
        
        <div class="login-body">
            <?php if ($error): ?>
                <div class="error">
                    ⚠️ <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <div class="role-toggle">
                    <button type="button" class="role-btn <?= $selected_role == 'admin' ? 'active' : '' ?>" 
                            data-role="admin" onclick="setRole('admin')">
                        👑 Admin
                    </button>
                    <button type="button" class="role-btn <?= $selected_role == 'kasir' ? 'active' : '' ?>" 
                            data-role="kasir" onclick="setRole('kasir')">
                        💼 Kasir
                    </button>
                </div>
                
                <input type="hidden" name="role" id="roleInput" value="<?= $selected_role ?>">
                
                <div class="form-group">
                    <label><i>👤</i> Username</label>
                    <div class="input-icon">
                        <i>📝</i>
                        <input type="text" name="username" id="username" required 
                               placeholder="Masukkan username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i>🔒</i> Password</label>
                    <div class="input-icon">
                        <i>🔐</i>
                        <input type="password" name="password" id="password" required 
                               placeholder="Masukkan password">
                    </div>
                </div>
                
                <button type="submit" class="login-btn" id="loginBtn">
                    <span id="btnText">Login sebagai Admin</span>
                </button>
            </form>
            
            <div class="demo-info">
                <p>📋 Demo Account</p>
                <div class="demo-credentials">
                    <div class="demo-badge">
                        <strong>Admin:</strong> admin / admin123
                    </div>
                    <div class="demo-badge">
                        <strong>Kasir:</strong> kasir1 / kasir123
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function setRole(role) {
            // Update hidden input
            document.getElementById('roleInput').value = role;
            
            // Update active class on buttons
            const buttons = document.querySelectorAll('.role-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-role') === role) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
            
            // Update button text
            const btnText = document.getElementById('btnText');
            if (role === 'admin') {
                btnText.innerHTML = '👑 Login sebagai Admin';
                // Optional: change placeholder for demo
                document.getElementById('username').placeholder = 'Masukkan username admin';
            } else {
                btnText.innerHTML = '💼 Login sebagai Kasir';
                document.getElementById('username').placeholder = 'Masukkan username kasir';
            }
        }
        
        // Set default on page load
        const selectedRole = '<?= $selected_role ?>';
        setRole(selectedRole);
        
        // Add keyboard shortcut (Enter key)
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('loginForm').submit();
            }
        });
    </script>
</body>
</html>