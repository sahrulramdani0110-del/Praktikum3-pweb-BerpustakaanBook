<?php
// Memanggil file koneksi
include 'koneksi.php';

// Logika saat tombol Booking diklik
if (isset($_POST['submit_booking'])) {
    $id_buku = $_POST['id_buku'];
    $nama = $_POST['nama_peminjam'];
    $tgl = date('Y-m-d');

    // Simpan ke tabel booking
    $conn->query("INSERT INTO booking (nama_peminjam, id_buku, tgl_booking) VALUES ('$nama', '$id_buku', '$tgl')");
    // Kurangi stok buku
    $conn->query("UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
    header("Location: index.php");
}

// Logika saat tombol Batal diklik
if (isset($_POST['batal_booking'])) {
    $id_b = $_POST['id_booking_batal'];
    $id_bk = $_POST['id_buku_batal'];

    $conn->query("DELETE FROM booking WHERE id_booking = '$id_b'");
    $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_bk'");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Booking Buku - Sahrul</title>
    <style>
        body { font-family: sans-serif; margin: 40px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { color: #333; border-bottom: 2px solid #3498db; padding-bottom: 5px; }
        .btn-booking { background: #27ae60; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px; }
        .btn-batal { background: #e74c3c; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px; }
    </style>
</head>
    <style>
      <styl>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');

    :root {
        /* Palet Biru Estetik */
        --bg-color: #eef2f7;
        --primary-blue: #0f172a; /* Dark Navy */
        --accent-blue: #3b82f6;  /* Bright Blue */
        --glass-white: rgba(255, 255, 255, 0.9);
        --text-main: #1e293b;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        /* Background Gradasi Biru Lembut */
        background: linear-gradient(120deg, #e0e7ff 0%, #f1f5f9 100%);
        background-attachment: fixed;
        min-height: 100vh;
        margin: 0;
        padding: 40px 20px;
        color: var(--text-main);
    }

    .container {
        max-width: 1100px;
        margin: 0 auto;
    }

    h2 {
        color: var(--primary-blue);
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Ikon Dekoratif sebelum judul */
    h2::before {
        content: '';
        display: inline-block;
        width: 12px;
        height: 12px;
        background: var(--accent-blue);
        border-radius: 50%;
        box-shadow: 0 0 10px var(--accent-blue);
    }

    /* Card Panel dengan efek Glassmorphism */
    .glass-panel {
        background: var(--glass-white);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.5);
        padding: 25px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
        margin-bottom: 40px;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    th {
        color: var(--accent-blue);
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        padding: 15px;
        text-align: left;
        border-bottom: 2px solid #f1f5f9;
    }

    td {
        padding: 18px 15px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.95rem;
    }

    tr:last-child td { border-bottom: none; }

    tr:hover td {
        background-color: rgba(59, 130, 246, 0.03);
    }

    /* Input Modern */
    input[type="text"] {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 10px 15px;
        border-radius: 10px;
        outline: none;
        transition: 0.3s;
        font-family: inherit;
    }

    input[type="text"]:focus {
        border-color: var(--accent-blue);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    /* Button Biru Estetik */
    .btn-booking {
        background: var(--accent-blue);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
    }

    .btn-booking:hover {
        background: var(--primary-blue);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(15, 23, 42, 0.2);
    }

    .btn-batal {
        background: transparent;
        color: #94a3b8;
        border: 1px solid #e2e8f0;
        padding: 8px 15px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-batal:hover {
        background: #fee2e2;
        color: #ef4444;
        border-color: #fee2e2;
    }

    /* Badge Stok */
    .stok-badge {
        background: #dbeafe;
        color: #1e40af;
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.85rem;
    }
</style>
</style>
    </style>
<body>

    <h2>Daftar Buku Tersedia</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $ambil = $conn->query("SELECT * FROM buku");
        while($b = $ambil->fetch_assoc()):
        ?>
        <tr>
            <td><?= $b['id_buku']; ?></td>
            <td><?= $b['judul']; ?></td>
            <td><?= $b['penulis']; ?></td>
            <td><?= $b['stok']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id_buku" value="<?= $b['id_buku']; ?>">
                    <input type="text" name="nama_peminjam" placeholder="Nama Anda" required>
                    <button type="submit" name="submit_booking" class="btn-booking">Booking</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Riwayat Booking</h2>
    <table>
        <tr>
            <th>ID Booking</th>
            <th>Nama Peminjam</th>
            <th>Buku</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
        <?php
        $riwayat = $conn->query("SELECT booking.*, buku.judul FROM booking JOIN buku ON booking.id_buku = buku.id_buku ORDER BY id_booking DESC");
        while($r = $riwayat->fetch_assoc()):
        ?>
        <tr>
            <td><?= $r['id_booking']; ?></td>
            <td><?= $r['nama_peminjam']; ?></td>
            <td><?= $r['judul']; ?></td>
            <td><?= $r['tgl_booking']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id_booking_batal" value="<?= $r['id_booking']; ?>">
                    <input type="hidden" name="id_buku_batal" value="<?= $r['id_buku']; ?>">
                    <button type="submit" name="batal_booking" class="btn-batal">Batal</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>