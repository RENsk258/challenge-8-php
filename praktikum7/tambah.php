<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$errors  = [];
$nama    = "";
$pembuat = "";
$dibeli  = "";
$stok    = "0";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Ambil input dari form
    $nama    = trim($_POST["nama"] ?? "");
    $pembuat = trim($_POST["pembuat"] ?? "");
    $dibeli  = trim($_POST["dibeli"] ?? "");
    $stok    = trim($_POST["stok"] ?? "0");

    // 2. Validasi input
    if ($nama === "") {
        $errors["nama"] = "Nama senjata wajib diisi.";
    }
    if ($pembuat === "") {
        $errors["pembuat"] = "Nama pembuat wajib diisi.";
    }
    if ($dibeli === "" || !is_numeric($dibeli) || (int) $dibeli < 0) {
        $errors["dibeli"] = "Jumlah dibeli harus berupa angka 0 atau lebih.";
    }
    if ($stok === "" || !is_numeric($stok) || (int) $stok < 0) {
        $errors["stok"] = "Stok harus berupa angka 0 atau lebih.";
    }

    // 3. Simpan ke database jika tidak ada error
    if (count($errors) === 0) {
        $statement = $pdo->prepare(
            "INSERT INTO senjata (nama, pembuat, dibeli, stok) 
             VALUES (:nama, :pembuat, :dibeli, :stok)"
        );
        $statement->execute([
            "nama"    => $nama,
            "pembuat" => $pembuat,
            "dibeli"  => (int) $dibeli,
            "stok"    => (int) $stok,
        ]);

        header("Location: index.php?sukses=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Senjata Baru</title>
</head>
<body>
    <h1>Tambah Senjata Baru</h1>
    <p><a href="index.php">&larr; Kembali ke Daftar Senjata</a></p>

    <?php if (count($errors) > 0): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $pesan): ?>
                <li><?= e($pesan) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="tambah.php">
        <p>
            <label>Nama Senjata:<br>
                <input type="text" name="nama" value="<?= e($nama) ?>" required>
            </label>
        </p>
        <p>
            <label>Pembuat (Blacksmith):<br>
                <input type="text" name="pembuat" value="<?= e($pembuat) ?>" required>
            </label>
        </p>
        <p>
            <label>Jumlah Dibeli:<br>
                <input type="number" name="dibeli" min="0" value="<?= e($dibeli) ?>" required>
            </label>
        </p>
        <p>
            <label>Stok Tersedia:<br>
                <input type="number" name="stok" min="0" value="<?= e($stok) ?>" required>
            </label>
        </p>
        <button type="submit">Simpan ke Database</button>
    </form>
</body>
</html>