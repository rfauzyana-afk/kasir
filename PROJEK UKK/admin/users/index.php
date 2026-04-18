<?php
require_once '../../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../../login.php');
}

// Ambil data users (hanya kasir)
$query = "SELECT * FROM users WHERE role = 'kasir' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
$flash = getFlashMessage();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User Kasir - Kasir App</title>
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
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            position: relative;
        }
        
        .header h2 {
            color: #5d3a1a;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 1px;
            position: relative;
        }
        
        .header h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #c49a6c;
            border-radius: 2px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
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
            background: linear-gradient(135deg, #6b451f 0%, #9b6735 100%);
        }
        
        .btn-warning {
            background: #c49a6c;
            color: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 6px 14px;
            font-size: 12px;
        }
        
        .btn-warning:hover {
            background: #8b5a2b;
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: #b8735a;
            color: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 6px 14px;
            font-size: 12px;
        }
        
        .btn-danger:hover {
            background: #9b5a42;
            transform: translateY(-1px);
        }
        
        table {
            width: 100%;
            background: #fff;
            border-collapse: collapse;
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
        
        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 12px;
            font-weight: 500;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .alert-success {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            color: #2e5c2e;
            border-left: 4px solid #4caf50;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            color: #b53b2c;
            border-left: 4px solid #f44336;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .action-buttons a {
            display: inline-block;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        /* Badge untuk status */
        .user-badge {
            display: inline-block;
            background: #e6ccb3;
            color: #5d3a1a;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 8px;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #c49a6c;
            font-size: 16px;
        }
        
        .empty-state p {
            margin-top: 10px;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .header h2 {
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
            
            .btn-primary {
                padding: 10px 20px;
                font-size: 13px;
            }
            
            .action-buttons {
                gap: 5px;
            }
            
            .btn-warning, .btn-danger {
                padding: 4px 10px;
                font-size: 11px;
            }
        }
        
        @media (max-width: 480px) {
            .navbar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            th, td {
                font-size: 12px;
                padding: 8px 6px;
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
        
        /* Kasir count indicator */
        .kasir-count {
            background: #e6ccb3;
            color: #5d3a1a;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-left: 15px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>👥 Kelola User Kasir</h1>
        <div>
            <a href="../index.php">🏠 Dashboard</a>
            <a href="../../logout.php">🚪 Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="header">
            <div style="display: flex; align-items: center;">
                <h2>Daftar Akun Kasir</h2>
                <span class="kasir-count"><?= mysqli_num_rows($result) ?> Kasir</span>
            </div>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Kasir Baru</a>
        </div>
        
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong>#<?= $row['id'] ?></strong></td>
                        <td>
                            <?= htmlspecialchars($row['username']) ?>
                            <span class="user-badge">Kasir</span>
                        </td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                        <td class="action-buttons">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning">
                                ✏️ Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger" 
                               onclick="return confirm('Yakin ingin menghapus akun kasir <?= htmlspecialchars($row['nama_lengkap']) ?>?')">
                                🗑️ Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-state">
                            👥 Belum ada akun kasir
                            <p>Klik tombol "Tambah Kasir Baru" untuk menambahkan akun kasir</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>