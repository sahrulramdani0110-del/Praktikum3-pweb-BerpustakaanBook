<?php
// Parameter Koneksi
$host = "127.0.0.1";  // Alamat server database
$user = "root";       // Username default MySQL
$pass = "";           // Password default (kosong)
$db   = "db_perpustakaan"; // Nama database yang dibuat di CMD
$port = 3306;         // Nomor port yang aktif di XAMPP Anda

// Membuat Koneksi ke MySQL
$conn = new mysqli($host, $user, $pass, $db, $port);

// Cek apakah koneksi berhasil atau gagal
if ($conn->connect_error) {
    // Jika gagal, tampilkan pesan error
    die("Koneksi gagal: " . $conn->connect_error);
} 

// Jika berhasil, kode di bawah ini tidak akan memunculkan pesan error apa pun
?>