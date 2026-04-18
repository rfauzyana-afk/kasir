<?php
// qris_payment.php - Halaman pembayaran QRIS
session_start();

if (!isset($_SESSION['user_id'])) {
    die('Unauthorized');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QRIS Payment</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5e6d3 0%, #e6ccb3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .payment-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .qr-code {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            display: inline-block;
            border: 2px solid #e6ccb3;
        }
        .amount {
            font-size: 28px;
            font-weight: bold;
            color: #5d3a1a;
            margin: 15px 0;
        }
        .status {
            padding: 10px;
            border-radius: 10px;
            margin-top: 20px;
            font-weight: 600;
        }
        .status.waiting {
            background: #fef9f0;
            color: #c49a6c;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
        }
        button {
            background: #5d3a1a;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 20px;
            font-weight: 600;
        }
        .countdown {
            font-size: 14px;
            color: #8b5a2b;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <h2>📱 QRIS Payment</h2>
        <div class="qr-code">
            <svg width="200" height="200" viewBox="0 0 200 200">
                <rect width="200" height="200" fill="#000" rx="10"/>
                <rect x="10" y="10" width="180" height="180" fill="white" rx="5"/>
                <g fill="#000">
                    <rect x="20" y="20" width="40" height="40"/>
                    <rect x="25" y="25" width="30" height="30" fill="white"/>
                    <rect x="30" y="30" width="20" height="20"/>
                    <rect x="140" y="20" width="40" height="40"/>
                    <rect x="145" y="25" width="30" height="30" fill="white"/>
                    <rect x="150" y="30" width="20" height="20"/>
                    <rect x="20" y="140" width="40" height="40"/>
                    <rect x="25" y="145" width="30" height="30" fill="white"/>
                    <rect x="30" y="150" width="20" height="20"/>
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
        <div class="amount" id="amount">Rp 0</div>
        <div class="status waiting" id="status">⏳ Menunggu pembayaran...</div>
        <div class="countdown" id="countdown">Sisa waktu: 05:00</div>
        <button onclick="simulatePayment()">💰 Simulasi Pembayaran Berhasil</button>
        <button onclick="window.close()" style="background: #b8735a; margin-top: 10px;">Tutup</button>
    </div>
    
    <script>
        let timeLeft = 300; // 5 menit
        let timer;
        
        // Ambil total dari localStorage
        const pendingData = localStorage.getItem('pending_transaksi');
        if (pendingData) {
            const data = JSON.parse(pendingData);
            document.getElementById('amount').innerHTML = 'Rp ' + data.total_bayar.toLocaleString('id-ID');
        }
        
        function startCountdown() {
            timer = setInterval(() => {
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    document.getElementById('status').innerHTML = '❌ Waktu pembayaran habis';
                    document.getElementById('status').className = 'status';
                    document.getElementById('status').style.background = '#f8d7da';
                    document.getElementById('status').style.color = '#721c24';
                } else {
                    timeLeft--;
                    const minutes = Math.floor(timeLeft / 60);
                    const seconds = timeLeft % 60;
                    document.getElementById('countdown').innerHTML = `Sisa waktu: ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                }
            }, 1000);
        }
        
        function simulatePayment() {
            // Simulasi pembayaran berhasil
            document.getElementById('status').innerHTML = '✅ Pembayaran Berhasil!';
            document.getElementById('status').className = 'status success';
            clearInterval(timer);
            
            // Set flag bahwa pembayaran berhasil
            localStorage.setItem('qris_payment_complete', 'true');
            
            // Tutup window setelah 2 detik
            setTimeout(() => {
                window.close();
            }, 2000);
        }
        
        startCountdown();
    </script>
</body>
</html>