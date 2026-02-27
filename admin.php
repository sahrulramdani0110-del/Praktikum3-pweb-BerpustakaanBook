<?php
session_start();
include 'koneksi.php';

// Proteksi: Jika belum login, tendang ke login.php
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Logika Tambah Buku
if (isset($_POST['tambah_buku'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    
    // Upload Gambar
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp_name, "img/" . $nama_gambar);

    $conn->query("INSERT INTO buku (judul, penulis, stok, harga, gambar) 
                  VALUES ('$judul', '$penulis', '$stok', '$harga', '$nama_gambar')");
    header("Location: admin.php");
}

// Logika Hapus Buku
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM buku WHERE id_buku = '$id'");
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Kelola Toko</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; padding: 40px; }
        .container { max-width: 900px; margin: 0 auto; }
        .glass-panel { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); margin-bottom: 30px; }
        input, button { padding: 12px; margin: 5px 0; border-radius: 10px; border: 1px solid #ddd; width: 100%; box-sizing: border-box; }
        button { background: #3b82f6; color: white; border: none; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        .btn-hapus { color: #ef4444; text-decoration: none; font-weight: bold; }
        .header-admin { display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
<div class="container">
    <div class="header-admin">
        <h2>🛠️ Admin Panel</h2>
        <a href="logout.php" style="color: #ef4444; font-weight: bold;">Logout</a>
    </div>

    <div class="glass-panel">
        <h3>Tambah Buku Baru</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="judul" placeholder="Judul Buku" required>
            <input type="text" name="penulis" placeholder="Penulis" required>
            <input type="number" name="harga" placeholder="Harga (Rp)" required>
            <input type="number" name="stok" placeholder="Jumlah Stok" required>
            <p style="font-size: 12px; color: #666; margin: 5px 0;">Upload Cover Buku:</p>
            <input type="file" name="gambar" required>
            <button type="submit" name="tambah_buku">Simpan ke Katalog</button>
        </form>
    </div>

    <div class="glass-panel">
        <h3>Stok Buku Saat Ini</h3>
        <table>
            <tr>
                <th>Cover</th>
                <th>Judul</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            <?php
            $ambil = $conn->query("SELECT * FROM buku");
            while($b = $ambil->fetch_assoc()):
            ?>
            <tr>
                <td><img src="img/<?= $b['gambar']; ?>" width="50" style="border-radius: 5px;"></td>
                <td><?= $b['judul']; ?></td>
                <td>Rp <?= number_format($b['harga']); ?></td>
                <td><?= $b['stok']; ?></td>
                <td>
                    <a href="admin.php?hapus=<?= $b['id_buku']; ?>" class="btn-hapus" onclick="return confirm('Hapus buku ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <a href="index.php">← Lihat Halaman Pembeli</a>
</div>
</body>
</html>