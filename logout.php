<?php
session_start(); // Harus dipanggil sebelum session_destroy()
session_destroy(); // Menghapus semua data session

// Redirect ke halaman login setelah logout
header("Location: login.php");
exit(); // Penting untuk menghentikan eksekusi script setelah header
?>