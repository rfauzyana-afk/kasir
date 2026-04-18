<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['items']) || empty($input['items'])) {
    echo json_encode(['success' => false, 'message' => 'Data transaksi tidak valid']);
    exit();
}

$user_id = $_SESSION['user_id'];
$total_bayar = $input['total_bayar'];
$jumlah_bayar = $input['jumlah_bayar'];
$kembalian = $input['kembalian'];
$items = $input['items'];

// Generate kode transaksi
$kode_transaksi = 'TRX' . date('YmdHis') . rand(100, 999);

// Mulai transaksi
mysqli_begin_transaction($conn);

try {
    // Insert transaksi
    $query = "INSERT INTO transaksi (kode_transaksi, user_id, total_bayar, jumlah_bayar, kembalian) 
              VALUES ('$kode_transaksi', $user_id, $total_bayar, $jumlah_bayar, $kembalian)";
    
    if (!mysqli_query($conn, $query)) {
        throw new Exception('Gagal menyimpan transaksi');
    }
    
    $transaksi_id = mysqli_insert_id($conn);
    
    // Insert detail transaksi dan update stok
    foreach ($items as $item) {
        $produk_id = $item['id'];
        $jumlah = $item['qty'];
        $harga_satuan = $item['harga'];
        $subtotal = $jumlah * $harga_satuan;
        
        // Insert detail
        $query_detail = "INSERT INTO detail_transaksi (transaksi_id, produk_id, jumlah, harga_satuan, subtotal) 
                        VALUES ($transaksi_id, $produk_id, $jumlah, $harga_satuan, $subtotal)";
        
        if (!mysqli_query($conn, $query_detail)) {
            throw new Exception('Gagal menyimpan detail transaksi');
        }
        
        // Update stok
        $query_update_stok = "UPDATE produk SET stok = stok - $jumlah WHERE id = $produk_id AND stok >= $jumlah";
        
        if (!mysqli_query($conn, $query_update_stok) || mysqli_affected_rows($conn) == 0) {
            throw new Exception('Stok tidak mencukupi untuk produk ID: ' . $produk_id);
        }
    }
    
    // Commit transaksi
    mysqli_commit($conn);
    
    echo json_encode([
        'success' => true,
        'transaksi_id' => $transaksi_id,
        'kode_transaksi' => $kode_transaksi
    ]);
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>