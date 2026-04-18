<?php
require_once '../config/database.php';

// Cek login dan role
if (!isLoggedIn()) {
    redirect('../login.php');
}

if (!isAdmin()) {
    redirect('../dashboard.php');
}

// Ambil data statistik
$query_produk = "SELECT COUNT(*) as total FROM produk";
$result_produk = mysqli_query($conn, $query_produk);
$total_produk = mysqli_fetch_assoc($result_produk)['total'];

$query_user = "SELECT COUNT(*) as total FROM users WHERE role = 'kasir'";
$result_user = mysqli_query($conn, $query_user);
$total_kasir = mysqli_fetch_assoc($result_user)['total'];

$query_penjualan = "SELECT SUM(total_bayar) as total FROM transaksi WHERE DATE(tanggal_transaksi) = CURDATE()";
$result_penjualan = mysqli_query($conn, $query_penjualan);
$total_penjualan = mysqli_fetch_assoc($result_penjualan)['total'] ?? 0;

$query_transaksi = "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal_transaksi) = CURDATE()";
$result_transaksi = mysqli_query($conn, $query_transaksi);
$total_transaksi = mysqli_fetch_assoc($result_transaksi)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kasir App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5e6d3;
        }
        
        /* Warna coklat yang digunakan:
        - Coklat tua: #5d3a1a
        - Coklat sedang: #8b5a2b
        - Coklat muda: #c49a6c
        - Coklat krem: #e6ccb3
        */
        
        .navbar {
            background: #5d3a1a;
            color: #f5e6d3;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(93, 58, 26, 0.2);
        }
        
        .navbar h1 {
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        .nav-links a {
            color: #f5e6d3;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-links a:hover {
            background: #8b5a2b;
            color: #fff;
            transform: translateY(-2px);
        }
        
        .container {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(93, 58, 26, 0.1);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #fff 0%, #fef9f0 100%);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(93, 58, 26, 0.15);
        }
        
        .stat-card h3 {
            color: #8b5a2b;
            font-size: 14px;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #5d3a1a;
        }
        
        .menu-header {
            margin-bottom: 25px;
            position: relative;
            display: inline-block;
        }
        
        .menu-header h2 {
            color: #5d3a1a;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        .menu-header::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #c49a6c;
            border-radius: 2px;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .menu-card {
            background: #fff;
            padding: 35px 25px;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(93, 58, 26, 0.08);
            background: linear-gradient(135deg, #fff 0%, #fef9f0 100%);
            position: relative;
            overflow: hidden;
        }
        
        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #5d3a1a, #c49a6c, #8b5a2b);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .menu-card:hover::before {
            transform: scaleX(1);
        }
        
        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(93, 58, 26, 0.2);
        }
        
        .menu-card h3 {
            margin-bottom: 15px;
            font-size: 26px;
            font-weight: 600;
            color: #5d3a1a;
        }
        
        .menu-card p {
            color: #8b5a2b;
            margin: 8px 0;
            font-size: 15px;
            line-height: 1.5;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .navbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .nav-links a {
                margin: 0 8px;
                display: inline-block;
            }
            
            .stats {
                gap: 15px;
            }
            
            .stat-card .number {
                font-size: 24px;
            }
            
            .menu-card h3 {
                font-size: 22px;
            }
        }
        
        @media (max-width: 480px) {
            .nav-links {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
            
            .nav-links a {
                margin: 0;
                font-size: 14px;
                padding: 6px 12px;
            }
            
            .menu-grid {
                gap: 20px;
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
    </style>
</head>
<body>
    <div class="navbar">
        <h1>☕ Admin Panel - Aplikasi Kasir</h1>
        <div class="nav-links">
            <a href="index.php">🏠 Dashboard</a>
            <a href="produk/">📦 Kelola Produk</a>
            <a href="users/">👥 Kelola User</a>
            <a href="laporan/">📊 Laporan</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <h3>📦 Total Produk</h3>
                <div class="number"><?= $total_produk ?></div>
            </div>
            <div class="stat-card">
                <h3>👥 Total Kasir</h3>
                <div class="number"><?= $total_kasir ?></div>
            </div>
            <div class="stat-card">
                <h3>💰 Penjualan Hari Ini</h3>
                <div class="number">Rp <?= number_format($total_penjualan, 0, ',', '.') ?></div>
            </div>
            <div class="stat-card">
                <h3>🧾 Transaksi Hari Ini</h3>
                <div class="number"><?= $total_transaksi ?></div>
            </div>
        </div>
        
        <div class="menu-header">
            <h2>Menu Admin</h2>
        </div>
        
        <div class="menu-grid">
            <a href="produk/" class="menu-card">
                <h3>📦 Kelola Produk</h3>
                <p>Tambah, edit, hapus produk</p>
                <p>Atur harga & stok dengan mudah</p>
            </a>
            <a href="users/" class="menu-card">
                <h3>👥 Kelola User</h3>
                <p>Tambah akun kasir baru</p>
                <p>Kelola user aplikasi dengan aman</p>
            </a>
            <a href="laporan/" class="menu-card">
                <h3>📊 Laporan</h3>
                <p>Lihat total penjualan</p>
                <p>Riwayat transaksi lengkap</p>
            </a>
        </div>
    </div>
</body>
</html>