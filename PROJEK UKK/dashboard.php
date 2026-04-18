<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Jika admin, redirect ke admin panel
if (isAdmin()) {
    redirect('admin/index.php');
}

// Ambil data produk untuk transaksi
$query_produk = "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk";
$result_produk = mysqli_query($conn, $query_produk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Kasir App</title>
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
            display: flex;
            gap: 25px;
            padding: 25px;
            max-width: 1600px;
            margin: 0 auto;
        }
        
        /* Produk List */
        .produk-list {
            flex: 2;
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(93, 58, 26, 0.08);
            background: linear-gradient(135deg, #fff 0%, #fef9f0 100%);
        }
        
        .search-box {
            margin-bottom: 20px;
        }
        
        .search-box input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e6ccb3;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
            color: #5d3a1a;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #c49a6c;
            box-shadow: 0 0 0 3px rgba(196, 154, 108, 0.1);
        }
        
        .search-box input::placeholder {
            color: #c49a6c;
        }
        
        .produk-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 18px;
            max-height: 550px;
            overflow-y: auto;
            padding-right: 5px;
        }
        
        .produk-card {
            background: #fff;
            padding: 18px 12px;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e6ccb3;
            text-align: center;
        }
        
        .produk-card:hover {
            transform: translateY(-3px);
            border-color: #c49a6c;
            box-shadow: 0 8px 20px rgba(93, 58, 26, 0.12);
            background: #fef9f0;
        }
        
        .produk-card h4 {
            margin-bottom: 10px;
            color: #5d3a1a;
            font-size: 16px;
            font-weight: 600;
        }
        
        .produk-card .price {
            color: #8b5a2b;
            font-weight: bold;
            font-size: 18px;
        }
        
        .produk-card .stock {
            color: #c49a6c;
            font-size: 12px;
            margin-top: 8px;
        }
        
        /* Keranjang */
        .cart {
            flex: 1;
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(93, 58, 26, 0.08);
            background: linear-gradient(135deg, #fff 0%, #fef9f0 100%);
            display: flex;
            flex-direction: column;
            height: fit-content;
            position: sticky;
            top: 25px;
        }
        
        .cart h3 {
            color: #5d3a1a;
            font-size: 22px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e6ccb3;
        }
        
        .cart-items-container {
            max-height: 350px;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #e6ccb3;
            transition: background 0.2s ease;
        }
        
        .cart-item:hover {
            background: #fef9f0;
        }
        
        .cart-item-info {
            flex: 2;
        }
        
        .cart-item-info strong {
            color: #5d3a1a;
            font-size: 14px;
        }
        
        .cart-item-info div:last-child {
            color: #8b5a2b;
            font-size: 12px;
            margin-top: 4px;
        }
        
        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .cart-item-qty button {
            width: 28px;
            height: 28px;
            border: none;
            background: #e6ccb3;
            color: #5d3a1a;
            cursor: pointer;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.2s ease;
        }
        
        .cart-item-qty button:hover {
            background: #c49a6c;
            color: white;
            transform: scale(1.05);
        }
        
        .cart-item-qty input {
            width: 50px;
            text-align: center;
            padding: 5px;
            border: 1px solid #e6ccb3;
            border-radius: 8px;
            background: #fef9f0;
            color: #5d3a1a;
            font-weight: 600;
        }
        
        .cart-item > div:last-child {
            font-weight: 600;
            color: #5d3a1a;
            min-width: 80px;
            text-align: right;
        }
        
        /* Diskon Section */
        .discount-section {
            background: #fef9f0;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 15px;
            border: 1px solid #e6ccb3;
        }
        
        .discount-section h4 {
            color: #5d3a1a;
            font-size: 14px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .discount-input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        
        .discount-input-group input {
            flex: 1;
            padding: 10px;
            border: 2px solid #e6ccb3;
            border-radius: 10px;
            font-size: 14px;
            background: #fff;
            color: #5d3a1a;
        }
        
        .discount-input-group input:focus {
            outline: none;
            border-color: #c49a6c;
        }
        
        .discount-type {
            display: flex;
            gap: 10px;
        }
        
        .discount-type button {
            flex: 1;
            padding: 8px;
            border: 2px solid #e6ccb3;
            border-radius: 10px;
            background: #fff;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: #5d3a1a;
        }
        
        .discount-type button.active {
            background: #5d3a1a;
            color: white;
            border-color: #5d3a1a;
        }
        
        .discount-type button:hover:not(.active) {
            background: #e6ccb3;
        }
        
        /* QRIS Section */
        .qris-section {
            background: #fef9f0;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 15px;
            border: 1px solid #e6ccb3;
        }
        
        .qris-section h4 {
            color: #5d3a1a;
            font-size: 14px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .qris-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1a5d3a 0%, #2b8b5a 100%);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .qris-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 93, 58, 0.3);
        }
        
        .payment-methods {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        .payment-method-btn {
            flex: 1;
            padding: 10px;
            border: 2px solid #e6ccb3;
            border-radius: 10px;
            background: #fff;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: #5d3a1a;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .payment-method-btn.active {
            background: #5d3a1a;
            color: white;
            border-color: #5d3a1a;
        }
        
        .payment-method-btn:hover:not(.active) {
            background: #e6ccb3;
        }
        
        .cart-total {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #e6ccb3;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            color: #5d3a1a;
        }
        
        .total-row.discount {
            color: #b8735a;
        }
        
        .total-row.total {
            font-size: 24px;
            font-weight: bold;
            color: #8b5a2b;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #e6ccb3;
        }
        
        .payment-section {
            margin-top: 20px;
        }
        
        .payment-section input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e6ccb3;
            border-radius: 12px;
            font-size: 16px;
            margin-bottom: 12px;
            background: #fef9f0;
            color: #5d3a1a;
            transition: all 0.3s ease;
        }
        
        .payment-section input:focus {
            outline: none;
            border-color: #c49a6c;
            box-shadow: 0 0 0 3px rgba(196, 154, 108, 0.1);
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-bottom: 10px;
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
        
        .btn-danger {
            background: #b8735a;
            color: white;
        }
        
        .btn-danger:hover {
            background: #9b5a42;
            transform: translateY(-2px);
        }
        
        /* Scrollbar */
        .produk-grid::-webkit-scrollbar,
        .cart-items-container::-webkit-scrollbar {
            width: 8px;
        }
        
        .produk-grid::-webkit-scrollbar-track,
        .cart-items-container::-webkit-scrollbar-track {
            background: #e6ccb3;
            border-radius: 10px;
        }
        
        .produk-grid::-webkit-scrollbar-thumb,
        .cart-items-container::-webkit-scrollbar-thumb {
            background: #c49a6c;
            border-radius: 10px;
        }
        
        .produk-grid::-webkit-scrollbar-thumb:hover,
        .cart-items-container::-webkit-scrollbar-thumb:hover {
            background: #8b5a2b;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .container {
                gap: 20px;
                padding: 20px;
            }
            
            .produk-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 15px;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                padding: 15px;
            }
            
            .cart {
                position: static;
            }
            
            .produk-grid {
                max-height: 400px;
            }
            
            .navbar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .payment-methods {
                flex-direction: column;
            }
        }
        
        @media (max-width: 480px) {
            .produk-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            }
            
            .produk-card {
                padding: 12px 8px;
            }
            
            .produk-card h4 {
                font-size: 14px;
            }
            
            .produk-card .price {
                font-size: 16px;
            }
            
            .cart-item {
                flex-wrap: wrap;
                gap: 8px;
            }
            
            .cart-item-qty {
                order: 2;
            }
            
            .discount-input-group {
                flex-direction: column;
            }
        }
        
        /* Empty state */
        .empty-cart {
            text-align: center;
            padding: 40px 20px;
            color: #c49a6c;
        }
        
        /* Kasir info */
        .kasir-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fef9f0;
            padding: 8px 15px;
            border-radius: 30px;
        }
        
        .kasir-info span {
            color: #c49a6c;
        }
        
        /* Modal QRIS */
        .qris-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .qris-modal.active {
            display: flex;
        }
        
        .qris-modal-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            animation: slideUp 0.3s ease;
        }
        
        .qris-modal-content h3 {
            color: #5d3a1a;
            margin-bottom: 20px;
        }
        
        .qris-qr-code {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            display: inline-block;
        }
        
        .qris-amount {
            font-size: 24px;
            font-weight: bold;
            color: #5d3a1a;
            margin: 15px 0;
        }
        
        .close-qris {
            background: #5d3a1a;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>💼 Kasir - <?= $_SESSION['nama_lengkap'] ?></h1>
        <div class="kasir-info">
            <span>🕐 <?= date('H:i') ?></span>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="produk-list">
            <div class="search-box">
                <input type="text" id="searchProduk" placeholder="🔍 Cari produk...">
            </div>
            <div class="produk-grid" id="produkGrid">
                <?php if (mysqli_num_rows($result_produk) > 0): ?>
                    <?php while ($produk = mysqli_fetch_assoc($result_produk)): ?>
                    <div class="produk-card" data-id="<?= $produk['id'] ?>" 
                         data-nama="<?= htmlspecialchars($produk['nama_produk']) ?>" 
                         data-harga="<?= $produk['harga'] ?>"
                         data-stok="<?= $produk['stok'] ?>">
                        <h4><?= htmlspecialchars($produk['nama_produk']) ?></h4>
                        <div class="price">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></div>
                        <div class="stock">📦 Stok: <?= $produk['stok'] ?></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #c49a6c; grid-column: 1/-1;">
                        📭 Belum ada produk tersedia
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="cart">
            <h3>🛒 Keranjang Belanja</h3>
            <div class="cart-items-container" id="cartItems"></div>
            
            <!-- Fitur Diskon -->
            <div class="discount-section">
                <h4>🎉 Diskon</h4>
                <div class="discount-input-group">
                    <input type="number" id="discountValue" placeholder="Nilai diskon" step="any">
                </div>
                <div class="discount-type">
                    <button type="button" class="discount-btn active" data-type="percentage">% Persen</button>
                    <button type="button" class="discount-btn" data-type="nominal">💰 Nominal</button>
                </div>
            </div>
            
            <!-- Fitur Metode Pembayaran -->
            <div class="qris-section">
                <h4>💳 Metode Pembayaran</h4>
                <div class="payment-methods">
                    <button type="button" class="payment-method-btn active" data-method="cash">
                        💵 Tunai
                    </button>
                    <button type="button" class="payment-method-btn" data-method="qris">
                        📱 QRIS
                    </button>
                </div>
            </div>
            
            <div class="cart-total">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">Rp 0</span>
                </div>
                <div class="total-row discount" id="discountRow" style="display: none;">
                    <span>Diskon:</span>
                    <span id="discountAmount">Rp 0</span>
                </div>
                <div class="total-row total">
                    <span>Total:</span>
                    <span id="totalAfterDiscount">Rp 0</span>
                </div>
                
                <!-- Input untuk pembayaran tunai (default) -->
                <div class="payment-section" id="cashPaymentSection">
                    <input type="number" id="jumlahBayar" placeholder="💰 Jumlah Bayar (Tunai)">
                    <div class="total-row total">
                        <span>Kembalian:</span>
                        <span id="kembalian">Rp 0</span>
                    </div>
                </div>
                
                <!-- Tombol QRIS -->
                <div id="qrisPaymentSection" style="display: none;">
                    <button class="qris-btn" onclick="openQRIS()">
                        📱 Bayar dengan QRIS
                    </button>
                    <p style="font-size: 12px; color: #c49a6c; text-align: center; margin-top: 10px;">
                        Scan QR Code untuk melakukan pembayaran
                    </p>
                </div>
                
                <button class="btn btn-primary" id="prosesBtn" onclick="prosesTransaksi()">
                    ✅ Proses Transaksi
                </button>
                <button class="btn btn-danger" onclick="clearCart()">
                    🗑️ Bersihkan Keranjang
                </button>
            </div>
        </div>
    </div>
    
    <!-- Modal QRIS -->
    <div id="qrisModal" class="qris-modal">
        <div class="qris-modal-content">
            <h3>📱 QRIS Payment</h3>
            <div class="qris-qr-code">
                <svg width="200" height="200" viewBox="0 0 200 200" style="background: white;">
                    <rect width="200" height="200" fill="#000" rx="10"/>
                    <rect x="10" y="10" width="180" height="180" fill="white" rx="5"/>
                    <!-- Simulasi QR Code sederhana -->
                    <g fill="#000">
                        <!-- Pojok kiri atas -->
                        <rect x="20" y="20" width="40" height="40"/>
                        <rect x="25" y="25" width="30" height="30" fill="white"/>
                        <rect x="30" y="30" width="20" height="20"/>
                        
                        <!-- Pojok kanan atas -->
                        <rect x="140" y="20" width="40" height="40"/>
                        <rect x="145" y="25" width="30" height="30" fill="white"/>
                        <rect x="150" y="30" width="20" height="20"/>
                        
                        <!-- Pojok kiri bawah -->
                        <rect x="20" y="140" width="40" height="40"/>
                        <rect x="25" y="145" width="30" height="30" fill="white"/>
                        <rect x="30" y="150" width="20" height="20"/>
                        
                        <!-- Pattern acak -->
                        <rect x="80" y="50" width="10" height="10"/>
                        <rect x="100" y="50" width="10" height="10"/>
                        <rect x="120" y="50" width="10" height="10"/>
                        <rect x="80" y="70" width="10" height="10"/>
                        <rect x="110" y="70" width="10" height="10"/>
                        <rect x="90" y="90" width="10" height="10"/>
                        <rect x="120" y="90" width="10" height="10"/>
                        <rect x="80" y="110" width="10" height="10"/>
                        <rect x="100" y="110" width="10" height="10"/>
                        <rect x="130" y="110" width="10" height="10"/>
                        <rect x="90" y="130" width="10" height="10"/>
                        <rect x="110" y="130" width="10" height="10"/>
                        <rect x="80" y="80" width="30" height="30" fill="white"/>
                        <rect x="100" y="100" width="10" height="10"/>
                    </g>
                </svg>
            </div>
            <div class="qris-amount" id="qrisAmount">Rp 0</div>
            <p>Scan QR Code dengan aplikasi mobile banking atau e-wallet</p>
            <button class="close-qris" onclick="closeQRIS()">Tutup</button>
        </div>
    </div>
    
    <script>
        let cart = [];
        let discountType = 'percentage'; // percentage or nominal
        let discountValue = 0;
        let paymentMethod = 'cash'; // cash or qris
        
        // Load cart dari localStorage
        if (localStorage.getItem('cart')) {
            cart = JSON.parse(localStorage.getItem('cart'));
            updateCartDisplay();
        }
        
        // Load diskon dari localStorage
        if (localStorage.getItem('discountType')) {
            discountType = localStorage.getItem('discountType');
            discountValue = parseFloat(localStorage.getItem('discountValue')) || 0;
            document.getElementById('discountValue').value = discountValue || '';
            updateDiscountButtons();
        }
        
        // Load payment method
        if (localStorage.getItem('paymentMethod')) {
            paymentMethod = localStorage.getItem('paymentMethod');
            updatePaymentMethodButtons();
            togglePaymentSection();
        }
        
        // Tambah ke keranjang
        document.querySelectorAll('.produk-card').forEach(card => {
            card.addEventListener('click', function() {
                const id = this.dataset.id;
                const nama = this.dataset.nama;
                const harga = parseInt(this.dataset.harga);
                const stok = parseInt(this.dataset.stok);
                
                addToCart(id, nama, harga, stok);
            });
        });
        
        function addToCart(id, nama, harga, stok) {
            const existing = cart.find(item => item.id === id);
            
            if (existing) {
                if (existing.qty < stok) {
                    existing.qty++;
                } else {
                    alert('⚠️ Stok tidak mencukupi!');
                    return;
                }
            } else {
                if (1 <= stok) {
                    cart.push({
                        id: id,
                        nama: nama,
                        harga: harga,
                        qty: 1
                    });
                } else {
                    alert('⚠️ Stok tidak mencukupi!');
                    return;
                }
            }
            
            saveCart();
            updateCartDisplay();
        }
        
        function updateQty(id, change) {
            const item = cart.find(item => item.id === id);
            if (item) {
                const newQty = item.qty + change;
                if (newQty <= 0) {
                    cart = cart.filter(item => item.id !== id);
                } else {
                    item.qty = newQty;
                }
                saveCart();
                updateCartDisplay();
            }
        }
        
        function getSubtotal() {
            return cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
        }
        
        function getDiscountAmount(subtotal) {
            if (discountValue <= 0) return 0;
            
            if (discountType === 'percentage') {
                let amount = subtotal * (discountValue / 100);
                return Math.min(amount, subtotal);
            } else {
                return Math.min(discountValue, subtotal);
            }
        }
        
        function getTotalAfterDiscount() {
            const subtotal = getSubtotal();
            const discountAmount = getDiscountAmount(subtotal);
            return subtotal - discountAmount;
        }
        
        function updateCartDisplay() {
            const cartItemsDiv = document.getElementById('cartItems');
            const subtotal = getSubtotal();
            const discountAmount = getDiscountAmount(subtotal);
            const totalAfterDiscount = subtotal - discountAmount;
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<div class="empty-cart">🛍️ Keranjang kosong<br><span style="font-size: 12px;">Klik produk untuk menambahkan</span></div>';
            } else {
                cartItemsDiv.innerHTML = cart.map(item => `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <strong>${item.nama}</strong>
                            <div>Rp ${item.harga.toLocaleString('id-ID')}</div>
                        </div>
                        <div class="cart-item-qty">
                            <button onclick="updateQty('${item.id}', -1)">-</button>
                            <input type="number" value="${item.qty}" readonly>
                            <button onclick="updateQty('${item.id}', 1)">+</button>
                        </div>
                        <div>Rp ${(item.harga * item.qty).toLocaleString('id-ID')}</div>
                    </div>
                `).join('');
            }
            
            // Update tampilan total
            document.getElementById('subtotal').innerHTML = 'Rp ' + subtotal.toLocaleString('id-ID');
            
            const discountRow = document.getElementById('discountRow');
            const discountAmountSpan = document.getElementById('discountAmount');
            
            if (discountAmount > 0) {
                discountRow.style.display = 'flex';
                discountAmountSpan.innerHTML = '- Rp ' + discountAmount.toLocaleString('id-ID');
            } else {
                discountRow.style.display = 'none';
            }
            
            document.getElementById('totalAfterDiscount').innerHTML = 'Rp ' + totalAfterDiscount.toLocaleString('id-ID');
            document.getElementById('qrisAmount').innerHTML = 'Rp ' + totalAfterDiscount.toLocaleString('id-ID');
            
            // Hitung kembalian untuk tunai
            const jumlahBayar = parseInt(document.getElementById('jumlahBayar').value) || 0;
            const kembalian = jumlahBayar - totalAfterDiscount;
            document.getElementById('kembalian').innerHTML = 'Rp ' + (kembalian >= 0 ? kembalian.toLocaleString('id-ID') : '0');
        }
        
        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }
        
        function saveDiscount() {
            localStorage.setItem('discountType', discountType);
            localStorage.setItem('discountValue', discountValue);
        }
        
        function savePaymentMethod() {
            localStorage.setItem('paymentMethod', paymentMethod);
        }
        
        function clearCart() {
            if (confirm('Yakin ingin membersihkan keranjang?')) {
                cart = [];
                saveCart();
                updateCartDisplay();
                document.getElementById('jumlahBayar').value = '';
            }
        }
        
        document.getElementById('jumlahBayar').addEventListener('input', function() {
            updateCartDisplay();
        });
        
        // Event listener untuk diskon
        document.getElementById('discountValue').addEventListener('input', function() {
            discountValue = parseFloat(this.value) || 0;
            saveDiscount();
            updateCartDisplay();
        });
        
        function updateDiscountButtons() {
            const buttons = document.querySelectorAll('.discount-btn');
            buttons.forEach(btn => {
                if (btn.dataset.type === discountType) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }
        
        document.querySelectorAll('.discount-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                discountType = this.dataset.type;
                updateDiscountButtons();
                saveDiscount();
                
                if (discountType === 'percentage' && discountValue > 100) {
                    discountValue = 100;
                    document.getElementById('discountValue').value = 100;
                    saveDiscount();
                }
                
                updateCartDisplay();
            });
        });
        
        // Payment method handlers
        function updatePaymentMethodButtons() {
            const buttons = document.querySelectorAll('.payment-method-btn');
            buttons.forEach(btn => {
                if (btn.dataset.method === paymentMethod) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }
        
        function togglePaymentSection() {
            const cashSection = document.getElementById('cashPaymentSection');
            const qrisSection = document.getElementById('qrisPaymentSection');
            const prosesBtn = document.getElementById('prosesBtn');
            
            if (paymentMethod === 'cash') {
                cashSection.style.display = 'block';
                qrisSection.style.display = 'none';
                prosesBtn.style.display = 'block';
            } else {
                cashSection.style.display = 'none';
                qrisSection.style.display = 'block';
                prosesBtn.style.display = 'none';
            }
        }
        
        document.querySelectorAll('.payment-method-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                paymentMethod = this.dataset.method;
                updatePaymentMethodButtons();
                savePaymentMethod();
                togglePaymentSection();
            });
        });
        
        // QRIS Functions
        function openQRIS() {
            const total = getTotalAfterDiscount();
            if (cart.length === 0) {
                alert('⚠️ Keranjang masih kosong!');
                return;
            }
            
            if (total <= 0) {
                alert('⚠️ Total belanja tidak valid!');
                return;
            }
            
            // Simpan data transaksi sementara
            const transaksiData = {
                items: cart,
                subtotal: getSubtotal(),
                discount: getDiscountAmount(getSubtotal()),
                discount_type: discountType,
                discount_value: discountValue,
                total_bayar: total,
                payment_method: 'qris'
            };
            
            localStorage.setItem('pending_transaksi', JSON.stringify(transaksiData));
            
            // Buka tab baru untuk pembayaran QRIS
            const qrisWindow = window.open('qris_payment.php', '_blank', 'width=500,height=600');
            
            // Modal QRIS sebagai konfirmasi
            const modal = document.getElementById('qrisModal');
            modal.classList.add('active');
            
            // Update amount di modal
            document.getElementById('qrisAmount').innerHTML = 'Rp ' + total.toLocaleString('id-ID');
            
            // Timer auto close modal setelah 30 detik
            setTimeout(() => {
                closeQRIS();
            }, 30000);
        }
        
        function closeQRIS() {
            const modal = document.getElementById('qrisModal');
            modal.classList.remove('active');
        }
        
        // Proses transaksi (untuk tunai)
        function prosesTransaksi() {
            if (cart.length === 0) {
                alert('⚠️ Keranjang masih kosong!');
                return;
            }
            
            if (paymentMethod === 'cash') {
                const totalAfterDiscount = getTotalAfterDiscount();
                const jumlahBayar = parseInt(document.getElementById('jumlahBayar').value);
                
                if (!jumlahBayar || jumlahBayar < totalAfterDiscount) {
                    alert('⚠️ Jumlah bayar kurang dari total belanja!');
                    return;
                }
                
                const subtotal = getSubtotal();
                const discountAmount = getDiscountAmount(subtotal);
                
                // Kirim ke server
                fetch('proses_transaksi.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        items: cart,
                        subtotal: subtotal,
                        discount: discountAmount,
                        discount_type: discountType,
                        discount_value: discountValue,
                        total_bayar: totalAfterDiscount,
                        jumlah_bayar: jumlahBayar,
                        kembalian: jumlahBayar - totalAfterDiscount,
                        payment_method: 'cash'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Transaksi berhasil!');
                        window.open('cetak_struk.php?id=' + data.transaksi_id, '_blank');
                        resetTransaksi();
                    } else {
                        alert('❌ Gagal memproses transaksi: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Terjadi kesalahan!');
                });
            }
        }
        
        function resetTransaksi() {
            cart = [];
            discountValue = 0;
            discountType = 'percentage';
            document.getElementById('discountValue').value = '';
            saveCart();
            saveDiscount();
            updateCartDisplay();
            document.getElementById('jumlahBayar').value = '';
            updateDiscountButtons();
        }
        
        // Check for QRIS payment completion (dipanggil dari window lain)
        window.addEventListener('storage', function(e) {
            if (e.key === 'qris_payment_complete' && e.newValue === 'true') {
                const pendingData = localStorage.getItem('pending_transaksi');
                if (pendingData) {
                    const transaksiData = JSON.parse(pendingData);
                    
                    // Kirim ke server
                    fetch('proses_transaksi.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            ...transaksiData,
                            payment_method: 'qris',
                            jumlah_bayar: transaksiData.total_bayar,
                            kembalian: 0
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ Pembayaran QRIS berhasil!');
                            window.open('cetak_struk.php?id=' + data.transaksi_id, '_blank');
                            resetTransaksi();
                            localStorage.removeItem('pending_transaksi');
                            localStorage.removeItem('qris_payment_complete');
                        } else {
                            alert('❌ Gagal memproses transaksi: ' + data.message);
                        }
                    });
                }
                closeQRIS();
            }
        });
        
        // Search produk
        document.getElementById('searchProduk').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const cards = document.querySelectorAll('.produk-card');
            
            cards.forEach(card => {
                const nama = card.querySelector('h4').innerText.toLowerCase();
                if (nama.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>