<?php
require_once '../../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../../login.php');
}

$id = (int)$_GET['id'];

// Cek apakah user memiliki transaksi
$check = "SELECT * FROM transaksi WHERE user_id = $id";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    setFlashMessage('danger', 'Kasir tidak dapat dihapus karena sudah memiliki riwayat transaksi!');
} else {
    $query = "DELETE FROM users WHERE id = $id AND role = 'kasir'";
    
    if (mysqli_query($conn, $query)) {
        setFlashMessage('success', 'Akun kasir berhasil dihapus!');
    } else {
        setFlashMessage('danger', 'Gagal menghapus akun kasir!');
    }
}

redirect('index.php');
?>