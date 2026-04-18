<?php
require_once '../../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../../login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    
    // Validasi input
    if (strlen($password) < 4) {
        $error = "Password minimal 4 karakter!";
    } else {
        // Cek username sudah ada atau belum
        $check = "SELECT id FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $check);
        
        if (mysqli_num_rows($result) > 0) {
            $error = "Username sudah digunakan! Silakan pilih username lain.";
        } else {
            $query = "INSERT INTO users (username, password, role, nama_lengkap) 
                      VALUES ('$username', MD5('$password'), 'kasir', '$nama_lengkap')";
            
            if (mysqli_query($conn, $query)) {
                setFlashMessage('success', 'Akun kasir berhasil ditambahkan!');
                redirect('index.php');
            } else {
                $error = "Gagal menambahkan akun: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kasir - Kasir App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5e6d3 0%, #e6ccb3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        /* Warna coklat yang digunakan:
        - Coklat tua: #5d3a1a
        - Coklat sedang: #8b5a2b
        - Coklat muda: #c49a6c
        - Coklat krem: #e6ccb3
        */
        
        .container {
            max-width: 550px;
            width: 100%;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(93, 58, 26, 0.15);
            overflow: hidden;
            animation: slideUp 0.4s ease;
        }
        
        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .form-header {
            background: linear-gradient(135deg, #5d3a1a 0%, #8b5a2b 100%);
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .form-header h2 {
            color: #f5e6d3;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-header p {
            color: #c49a6c;
            font-size: 14px;
        }
        
        .form-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 30px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .form-body {
            padding: 35px 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #5d3a1a;
            font-size: 14px;
            letter-spacing: 0.5px;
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
            font-family: inherit;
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
        
        .form-group input::placeholder {
            color: #c49a6c;
            opacity: 0.6;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #5d3a1a 0%, #8b5a2b 100%);
            color: white;
            box-shadow: 0 4px 10px rgba(93, 58, 26, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(93, 58, 26, 0.3);
            background: linear-gradient(135deg, #6b451f 0%, #9b6735 100%);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: #e6ccb3;
            color: #5d3a1a;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .btn-secondary:hover {
            background: #c49a6c;
            color: white;
            transform: translateY(-2px);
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
        
        /* Info tips */
        .info-tips {
            background: #fef9f0;
            border-radius: 12px;
            padding: 12px 15px;
            margin-top: 20px;
            border-left: 3px solid #c49a6c;
        }
        
        .info-tips p {
            color: #8b5a2b;
            font-size: 12px;
            margin: 5px 0;
        }
        
        .info-tips p:first-child {
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        /* Password strength indicator */
        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e6ccb3;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .strength-bar {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-text {
            font-size: 11px;
            margin-top: 5px;
            color: #8b5a2b;
        }
        
        /* Responsive */
        @media (max-width: 640px) {
            body {
                padding: 15px;
            }
            
            .form-header {
                padding: 25px;
            }
            
            .form-header h2 {
                font-size: 24px;
            }
            
            .form-body {
                padding: 25px 20px;
            }
            
            .button-group {
                flex-direction: column;
                gap: 12px;
            }
            
            .btn {
                padding: 12px;
            }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #e6ccb3;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c49a6c;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #8b5a2b;
        }
        
        /* Icon styling */
        .user-icon {
            text-align: center;
            margin-bottom: 20px;
            font-size: 48px;
        }
        
        .suggested-format {
            font-size: 11px;
            color: #c49a6c;
            margin-top: 5px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-header">
            <div class="user-icon">👤</div>
            <h2>Tambah Akun Kasir</h2>
            <p>Buat akun baru untuk petugas kasir</p>
        </div>
        
        <div class="form-body">
            <?php if (isset($error)): ?>
                <div class="error">
                    ⚠️ <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="formTambahKasir">
                <div class="form-group">
                    <label><i>👤</i> Username</label>
                    <input type="text" name="username" required 
                           placeholder="Contoh: kasir2, kasir_ahmad"
                           value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                    <span class="suggested-format">* Gunakan username unik, tanpa spasi</span>
                </div>
                
                <div class="form-group">
                    <label><i>🔒</i> Password</label>
                    <input type="password" name="password" id="password" required 
                           placeholder="Minimal 4 karakter">
                    <div class="password-strength">
                        <div class="strength-bar" id="strengthBar"></div>
                    </div>
                    <div class="strength-text" id="strengthText"></div>
                    <span class="suggested-format">* Password minimal 4 karakter untuk keamanan</span>
                </div>
                
                <div class="form-group">
                    <label><i>📝</i> Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required 
                           placeholder="Nama lengkap kasir"
                           value="<?= isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : '' ?>">
                    <span class="suggested-format">* Nama sesuai identitas untuk laporan</span>
                </div>
                
                <div class="info-tips">
                    <p>💡 Informasi Penting:</p>
                    <p>• Username akan digunakan untuk login kasir</p>
                    <p>• Password dapat diubah nanti melalui menu edit</p>
                    <p>• Nama lengkap akan muncul di laporan transaksi</p>
                    <p>• Kasir hanya bisa melakukan transaksi, tidak bisa mengelola data</p>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Akun
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const length = password.length;
            
            let strength = 0;
            let message = '';
            let color = '';
            
            if (length === 0) {
                strength = 0;
                message = '';
                color = '#e6ccb3';
            } else if (length < 4) {
                strength = 25;
                message = '⚠️ Password terlalu pendek (minimal 4 karakter)';
                color = '#b8735a';
            } else if (length >= 4 && length < 6) {
                strength = 50;
                message = '🔓 Keamanan: Rendah';
                color = '#c49a6c';
            } else if (length >= 6 && length < 8) {
                strength = 75;
                message = '🔐 Keamanan: Sedang';
                color = '#8b5a2b';
            } else {
                strength = 100;
                message = '🔒 Keamanan: Kuat';
                color = '#5d3a1a';
            }
            
            strengthBar.style.width = strength + '%';
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = message;
            strengthText.style.color = color;
        });
    </script>
</body>
</html>