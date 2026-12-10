<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$statement = $pdo->query("SELECT id, nama, pembuat, dibeli, stok FROM senjata ORDER BY nama");
$daftarSenjata = $statement->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Senjata Blacksmith</title>
</head>
<body>
    <h1>Daftar Senjata</h1>

    <?php if (isset($_GET['sukses'])): ?>
        <p style="color: green; font-weight: bold;">Senjata baru berhasil ditambahkan ke database!</p>
    <?php endif; ?>

    <p><a href="tambah.php">+ Tambah Senjata Baru</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Senjata</th>
                <th>Pembuat</th>
                <th>Dibeli</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarSenjata as $senjata): ?>
                <tr>
                    <td><?= e((string) $senjata['id']) ?></td>
                    <td><?= e($senjata['nama']) ?></td>
                    <td><?= e($senjata['pembuat']) ?></td>
                    <td><?= e((string) $senjata['dibeli']) ?></td>
                    <td><?= e((string) $senjata['stok']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>