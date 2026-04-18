<?php
require_once '../../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../../login.php');
}

// Filter laporan
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'hari_ini';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Query berdasarkan filter
switch ($filter) {
    case 'hari_ini':
        $where = "DATE(t.tanggal_transaksi) = CURDATE()";
        break;
    case 'minggu_ini':
        $where = "YEARWEEK(t.tanggal_transaksi) = YEARWEEK(CURDATE())";
        break;
    case 'bulan_ini':
        $where = "MONTH(t.tanggal_transaksi) = MONTH(CURDATE()) AND YEAR(t.tanggal_transaksi) = YEAR(CURDATE())";
        break;
    case 'custom':
        $where = "DATE(t.tanggal_transaksi) BETWEEN '$start_date' AND '$end_date'";
        break;
    default:
        $where = "DATE(t.tanggal_transaksi) = CURDATE()";
}

// Ambil laporan transaksi
$query = "SELECT 
            t.kode_transaksi,
            t.tanggal_transaksi,
            u.nama_lengkap as nama_kasir,
            t.total_bayar,
            t.jumlah_bayar,
            t.kembalian
          FROM transaksi t
          JOIN users u ON t.user_id = u.id
          WHERE $where
          ORDER BY t.tanggal_transaksi DESC";
$result = mysqli_query($conn, $query);

// Ambil total penjualan
$query_total = "SELECT SUM(total_bayar) as total FROM transaksi t WHERE $where";
$result_total = mysqli_query($conn, $query_total);
$total_penjualan = mysqli_fetch_assoc($result_total)['total'] ?? 0;

// Ambil jumlah transaksi
$query_count = "SELECT COUNT(*) as jumlah FROM transaksi t WHERE $where";
$result_count = mysqli_query($conn, $query_count);
$jumlah_transaksi = mysqli_fetch_assoc($result_count)['jumlah'] ?? 0;

// Ambil laporan per produk
$query_produk = "SELECT 
                    p.nama_produk,
                    p.kode_produk,
                    SUM(dt.jumlah) as total_terjual,
                    SUM(dt.subtotal) as total_omzet
                  FROM detail_transaksi dt
                  JOIN produk p ON dt.produk_id = p.id
                  JOIN transaksi t ON dt.transaksi_id = t.id
                  WHERE $where
                  GROUP BY p.id, p.nama_produk, p.kode_produk
                  ORDER BY total_terjual DESC";
$result_produk = mysqli_query($conn, $query_produk);

// Menentukan judul laporan berdasarkan filter
$judul_laporan = '';
switch ($filter) {
    case 'hari_ini':
        $judul_laporan = 'Laporan Penjualan Hari Ini';
        break;
    case 'minggu_ini':
        $judul_laporan = 'Laporan Penjualan Minggu Ini';
        break;
    case 'bulan_ini':
        $judul_laporan = 'Laporan Penjualan Bulan Ini';
        break;
    case 'custom':
        $judul_laporan = 'Laporan Penjualan ' . date('d/m/Y', strtotime($start_date)) . ' - ' . date('d/m/Y', strtotime($end_date));
        break;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Kasir App</title>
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
        
        .navbar a {
            color: #f5e6d3;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .navbar a:hover {
            background: #8b5a2b;
            transform: translateY(-2px);
        }
        
        .container {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .filter-form {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(93, 58, 26, 0.08);
            background: linear-gradient(135deg, #fff 0%, #fef9f0 100%);
        }
        
        .filter-group {
            display: inline-block;
            margin-right: 20px;
            margin-bottom: 10px;
        }
        
        .filter-group label {
            margin-right: 8px;
            color: #5d3a1a;
            font-weight: 600;
            font-size: 14px;
        }
        
        .filter-group select,
        .filter-group input {
            padding: 10px 15px;
            border: 2px solid #e6ccb3;
            border-radius: 10px;
            font-size: 14px;
            background: #fff;
            color: #5d3a1a;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #c49a6c;
            box-shadow: 0 0 0 3px rgba(196, 154, 108, 0.1);
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #5d3a1a 0%, #8b5a2b 100%);
            color: white;
            box-shadow: 0 2px 5px rgba(93, 58, 26, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(93, 58, 26, 0.3);
        }
        
        .btn-print {
            background: #c49a6c;
            color: white;
            margin-bottom: 20px;
            padding: 12px 24px;
            font-size: 15px;
        }
        
        .btn-print:hover {
            background: #8b5a2b;
            transform: translateY(-2px);
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(93, 58, 26, 0.08);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #fff 0%, #fef9f0 100%);
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(93, 58, 26, 0.12);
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
        
        .section-title {
            margin: 30px 0 15px 0;
            color: #5d3a1a;
            font-size: 22px;
            font-weight: 600;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: #c49a6c;
            border-radius: 2px;
        }
        
        table {
            width: 100%;
            background: #fff;
            border-collapse: collapse;
            margin-bottom: 30px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(93, 58, 26, 0.08);
        }
        
        th {
            background: #5d3a1a;
            color: #f5e6d3;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 12px;
            text-align: left;
            color: #5d3a1a;
            border-bottom: 1px solid #e6ccb3;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover {
            background: #fef9f0;
            transition: background 0.2s ease;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #c49a6c;
            font-size: 16px;
        }
        
        /* Print style */
        @media print {
            .navbar, .filter-form, .btn-print, .btn-primary {
                display: none;
            }
            
            body {
                background: white;
                padding: 20px;
            }
            
            .container {
                padding: 0;
            }
            
            .stat-card, table {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            .section-title {
                color: #000;
            }
            
            th {
                background: #f0f0f0;
                color: #000;
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .filter-group {
                display: block;
                margin-bottom: 15px;
                width: 100%;
            }
            
            .filter-group select,
            .filter-group input {
                width: 100%;
            }
            
            .stats {
                gap: 15px;
            }
            
            .stat-card .number {
                font-size: 24px;
            }
            
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 13px;
            }
            
            .section-title {
                font-size: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .navbar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .stat-card {
                padding: 18px;
            }
            
            .stat-card .number {
                font-size: 20px;
            }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #e6ccb3;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c49a6c;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #8b5a2b;
        }
        
        /* Date range indicator */
        .date-range {
            background: #e6ccb3;
            padding: 8px 15px;
            border-radius: 10px;
            display: inline-block;
            margin-bottom: 20px;
            color: #5d3a1a;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Toolbar */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📊 Laporan Penjualan</h1>
        <div>
            <a href="../index.php">🏠 Dashboard</a>
            <a href="../../logout.php">🚪 Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="filter-form">
            <form method="GET" action="">
                <div class="filter-group">
                    <label>📅 Filter:</label>
                    <select name="filter" onchange="this.form.submit()">
                        <option value="hari_ini" <?= $filter == 'hari_ini' ? 'selected' : '' ?>>Hari Ini</option>
                        <option value="minggu_ini" <?= $filter == 'minggu_ini' ? 'selected' : '' ?>>Minggu Ini</option>
                        <option value="bulan_ini" <?= $filter == 'bulan_ini' ? 'selected' : '' ?>>Bulan Ini</option>
                        <option value="custom" <?= $filter == 'custom' ? 'selected' : '' ?>>Custom</option>
                    </select>
                </div>
                
                <?php if ($filter == 'custom'): ?>
                <div class="filter-group">
                    <label>📆 Dari:</label>
                    <input type="date" name="start_date" value="<?= $start_date ?>">
                </div>
                <div class="filter-group">
                    <label>📆 Sampai:</label>
                    <input type="date" name="end_date" value="<?= $end_date ?>">
                </div>
                <div class="filter-group">
                    <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
                </div>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <h3>💰 Total Penjualan</h3>
                <div class="number">Rp <?= number_format($total_penjualan, 0, ',', '.') ?></div>
            </div>
            <div class="stat-card">
                <h3>🧾 Jumlah Transaksi</h3>
                <div class="number"><?= $jumlah_transaksi ?> Transaksi</div>
            </div>
            <div class="stat-card">
                <h3>📈 Rata-rata Transaksi</h3>
                <div class="number">
                    Rp <?= $jumlah_transaksi > 0 ? number_format($total_penjualan / $jumlah_transaksi, 0, ',', '.') : 0 ?>
                </div>
            </div>
        </div>
        
        <div class="toolbar">
            <div class="date-range">
                📅 Periode: <?= $judul_laporan ?>
            </div>
            <button onclick="window.print()" class="btn btn-print">
                🖨️ Cetak Laporan
            </button>
        </div>
        
        <h3 class="section-title">📋 Detail Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total Bayar</th>
                    <th>Jumlah Bayar</th>
                    <th>Kembalian</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><strong><?= $row['kode_transaksi'] ?></strong></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal_transaksi'])) ?></td>
                    <td><?= $row['nama_kasir'] ?></td>
                    <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['kembalian'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
                
                <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="6" class="empty-state">
                        📭 Tidak ada data transaksi pada periode ini
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <h3 class="section-title">📦 Laporan Per Produk</h3>
        <table>
            <thead>
                <tr>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Total Terjual</th>
                    <th>Total Omzet</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result_produk)): ?>
                <tr>
                    <td><?= $row['kode_produk'] ?></td>
                    <td><?= $row['nama_produk'] ?></td>
                    <td><strong><?= $row['total_terjual'] ?></strong> pcs</td>
                    <td>Rp <?= number_format($row['total_omzet'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
                
                <?php if (mysqli_num_rows($result_produk) == 0): ?>
                <tr>
                    <td colspan="4" class="empty-state">
                        📭 Tidak ada data penjualan produk pada periode ini
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>