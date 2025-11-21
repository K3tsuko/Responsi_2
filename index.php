<?php
session_start();

// Redirect jika belum login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

// Auto logout setelah 10 detik
if (time() - $_SESSION['time'] > 10) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Index</title>
    <meta http-equiv="refresh" content="1">
</head>
<body>

    <h2>sip Berhasil masuk <?= $_SESSION['login'] ?>!</h2>
    <p>Ini cuma login testing saja :v</p>
    <a href="logout.php">Logout</a>

</body>
</html>
