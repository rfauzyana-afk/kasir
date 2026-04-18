<?php
require_once '../../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../../login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_produk = mysqli_real_escape_string($conn, $_POST['kode_produk']);
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    
    // Cek apakah kode produk sudah ada
    $check_query = "SELECT id FROM produk WHERE kode_produk = '$kode_produk'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "Kode produk sudah digunakan!";
    } else {
        $query = "INSERT INTO produk (kode_produk, nama_produk, harga, stok) 
                  VALUES ('$kode_produk', '$nama_produk', $harga, $stok)";
        
        if (mysqli_query($conn, $query)) {
            setFlashMessage('success', 'Produk berhasil ditambahkan!');
            redirect('index.php');
        } else {
            $error = "Gagal menambahkan produk: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Kasir App</title>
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
        
        /* Input number styling */
        .form-group input[type="number"] {
            -moz-appearance: textfield;
        }
        
        .form-group input[type="number"]::-webkit-inner-spin-button,
        .form-group input[type="number"]::-webkit-outer-spin-button {
            opacity: 0.5;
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
        
        /* Product icon */
        .product-icon {
            text-align: center;
            margin-bottom: 20px;
            font-size: 48px;
        }
        
        /* Suggested format */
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
            <div class="product-icon">➕</div>
            <h2>Tambah Produk Baru</h2>
            <p>Masukkan informasi produk yang akan dijual</p>
        </div>
        
        <div class="form-body">
            <?php if (isset($error)): ?>
                <div class="error">
                    ⚠️ <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label><i>📝</i> Kode Produk</label>
                    <input type="text" name="kode_produk" required 
                           placeholder="Contoh: BRG001, SKU001, dll"
                           value="<?= isset($_POST['kode_produk']) ? htmlspecialchars($_POST['kode_produk']) : '' ?>">
                    <span class="suggested-format">* Gunakan kode unik untuk memudahkan pencarian</span>
                </div>
                
                <div class="form-group">
                    <label><i>📦</i> Nama Produk</label>
                    <input type="text" name="nama_produk" required 
                           placeholder="Nama produk lengkap"
                           value="<?= isset($_POST['nama_produk']) ? htmlspecialchars($_POST['nama_produk']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label><i>💰</i> Harga (Rp)</label>
                    <input type="number" name="harga" required 
                           placeholder="0" min="0" step="1000"
                           value="<?= isset($_POST['harga']) ? $_POST['harga'] : '' ?>">
                    <span class="suggested-format">* Harga dalam Rupiah, tanpa titik atau koma</span>
                </div>
                
                <div class="form-group">
                    <label><i>📊</i> Stok Awal</label>
                    <input type="number" name="stok" required 
                           placeholder="0" min="0"
                           value="<?= isset($_POST['stok']) ? $_POST['stok'] : '' ?>">
                    <span class="suggested-format">* Jumlah barang tersedia di gudang</span>
                </div>
                
                <div class="info-tips">
                    <p>💡 Tips Pengisian:</p>
                    <p>• Gunakan kode produk yang mudah diingat (contoh: BRG001, FNB001)</p>
                    <p>• Nama produk sebaiknya jelas dan spesifik</p>
                    <p>• Harga diisi tanpa menggunakan titik atau koma</p>
                    <p>• Stok awal bisa diisi 0 jika belum ada barang</p>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Produk
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>