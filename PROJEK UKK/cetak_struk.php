<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    die('Unauthorized');
}

$transaksi_id = (int)$_GET['id'];

// Ambil data transaksi
$query = "SELECT t.*, u.nama_lengkap as kasir 
          FROM transaksi t 
          JOIN users u ON t.user_id = u.id 
          WHERE t.id = $transaksi_id";
$result = mysqli_query($conn, $query);
$transaksi = mysqli_fetch_assoc($result);

if (!$transaksi) {
    die('Transaksi tidak ditemukan');
}

// Ambil detail transaksi
$query_detail = "SELECT dt.*, p.nama_produk 
                 FROM detail_transaksi dt 
                 JOIN produk p ON dt.produk_id = p.id 
                 WHERE dt.transaksi_id = $transaksi_id";
$result_detail = mysqli_query($conn, $query_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Kasir App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', 'Segoe UI', monospace;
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
        
        .struk {
            max-width: 380px;
            width: 100%;
            margin: 0 auto;
            background: #fffef7;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(93, 58, 26, 0.2);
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
        
        .struk-content {
            padding: 25px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px dashed #e6ccb3;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        
        .header h3 {
            color: #5d3a1a;
            font-size: 22px;
            margin-bottom: 8px;
            font-weight: 700;
            letter-spacing: 2px;
        }
        
        .header p {
            color: #8b5a2b;
            font-size: 11px;
            line-height: 1.5;
        }
        
        .store-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }
        
        .info {
            background: #fef9f0;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
            font-size: 11px;
            border-left: 3px solid #c49a6c;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            color: #5d3a1a;
        }
        
        .info-row:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            font-weight: 600;
            color: #8b5a2b;
        }
        
        .items {
            margin: 15px 0;
            border-top: 1px dashed #e6ccb3;
            border-bottom: 1px dashed #e6ccb3;
            padding: 12px 0;
        }
        
        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 12px;
            color: #5d3a1a;
        }
        
        .item:last-child {
            margin-bottom: 0;
        }
        
        .item-detail {
            flex: 2;
        }
        
        .item-name {
            font-weight: 600;
            margin-bottom: 3px;
        }
        
        .item-price {
            font-size: 10px;
            color: #8b5a2b;
        }
        
        .item-total {
            font-weight: 600;
            text-align: right;
            min-width: 80px;
        }
        
        .total {
            margin: 15px 0;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
            color: #5d3a1a;
        }
        
        .total-row.total {
            font-weight: bold;
            font-size: 18px;
            color: #5d3a1a;
            border-top: 2px solid #e6ccb3;
            padding-top: 12px;
            margin-top: 12px;
        }
        
        .total-row.total span:first-child {
            color: #8b5a2b;
        }
        
        .total-row.total span:last-child {
            color: #5d3a1a;
            font-size: 20px;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #e6ccb3;
            font-size: 10px;
            color: #c49a6c;
        }
        
        .footer p {
            margin-bottom: 5px;
        }
        
        .thanks {
            font-size: 11px;
            font-weight: 600;
            color: #8b5a2b;
            margin-top: 10px;
        }
        
        /* Button styling */
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
            padding: 0 25px 25px 25px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-family: 'Segoe UI', sans-serif;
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
        
        .btn-secondary {
            background: #e6ccb3;
            color: #5d3a1a;
        }
        
        .btn-secondary:hover {
            background: #c49a6c;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Print style */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            
            .struk {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }
            
            .button-group {
                display: none;
            }
            
            .struk-content {
                padding: 15px;
            }
            
            .info {
                background: none;
                border-left: none;
                padding: 0;
            }
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .struk-content {
                padding: 20px;
            }
            
            .button-group {
                flex-direction: column;
                gap: 10px;
                padding: 0 20px 20px 20px;
            }
            
            .btn {
                padding: 10px 20px;
            }
            
            .total-row.total span:last-child {
                font-size: 18px;
            }
        }
        
        /* Animation for print button */
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .btn-primary {
            animation: pulse 2s infinite;
        }
        
        .btn-primary:hover {
            animation: none;
        }
        
        /* QR Code style (optional) */
        .qr-placeholder {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
            color: #c49a6c;
        }
        
        /* Divider */
        .divider {
            text-align: center;
            margin: 10px 0;
            color: #e6ccb3;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="struk-content">
            <div class="header">
                <div class="store-icon">🏪</div>
                <h3>TOKO KASIR</h3>
                <p>Jl. Contoh No. 123<br>Telp. 08123456789</p>
                <div class="divider">~ * ~</div>
            </div>
            
            <div class="info">
                <div class="info-row">
                    <span class="info-label">No. Transaksi</span>
                    <span><?= $transaksi['kode_transaksi'] ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal</span>
                    <span><?= date('d/m/Y H:i:s', strtotime($transaksi['tanggal_transaksi'])) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Kasir</span>
                    <span><?= htmlspecialchars($transaksi['kasir']) ?></span>
                </div>
            </div>
            
            <div class="items">
                <?php while ($item = mysqli_fetch_assoc($result_detail)): ?>
                <div class="item">
                    <div class="item-detail">
                        <div class="item-name"><?= htmlspecialchars($item['nama_produk']) ?></div>
                        <div class="item-price"><?= $item['jumlah'] ?> x Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></div>
                    </div>
                    <div class="item-total">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <div class="total">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span>Rp <?= number_format($transaksi['total_bayar'], 0, ',', '.') ?></span>
                </div>
                <div class="total-row">
                    <span>Bayar</span>
                    <span>Rp <?= number_format($transaksi['jumlah_bayar'], 0, ',', '.') ?></span>
                </div>
                <div class="total-row total">
                    <span>Kembalian</span>
                    <span>Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?></span>
                </div>
            </div>
            
            <div class="footer">
                <p>✨ Terima kasih telah berbelanja ✨</p>
                <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
                <div class="divider">~ * ~</div>
                <div class="thanks">💝 Selamat berbelanja kembali 💝</div>
            </div>
        </div>
    </div>
    
    <div class="button-group">
        <button onclick="window.print()" class="btn btn-primary">
            🖨️ Cetak Struk
        </button>
        <button onclick="window.close()" class="btn btn-secondary">
            ✖️ Tutup
        </button>
    </div>
    
    <script>
        // Auto print with delay
        window.onload = function() {
            setTimeout(function() {
                // Optional: auto print, uncomment if needed
                // window.print();
            }, 500);
        }
        
        // Keyboard shortcut: Ctrl+P to print
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>