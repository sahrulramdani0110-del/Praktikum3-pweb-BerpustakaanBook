<?php
session_start();
session_destroy(); // Menghapus semua karcis login
header("Location: login.php"); // Balik ke halaman login
?>