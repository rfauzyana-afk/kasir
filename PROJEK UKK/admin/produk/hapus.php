<?php
require_once '../../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../../login.php');
}

$id = (int)$_GET['id'];

// Cek apakah produk memiliki transaksi
$check = "SELECT * FROM detail_transaksi WHERE produk_id = $id";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    setFlashMessage('danger', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi!');
} else {
    $query = "DELETE FROM produk WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        setFlashMessage('success', 'Produk berhasil dihapus!');
    } else {
        setFlashMessage('danger', 'Gagal menghapus produk!');
    }
}

redirect('index.php');
?>