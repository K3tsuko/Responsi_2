<?php
session_start();

// Initialize session arrays
$_SESSION['users']['u'] = $_SESSION['users']['u'] ?? [];
$_SESSION['users']['p'] = $_SESSION['users']['p'] ?? [];

$msg = "";
$err = "";

// Add Username
if (isset($_POST['tambah_username'])) {
    if (!empty($_POST['username'])) {
        $_SESSION['users']['u'][] = $_POST['username'];
        $msg = "Username <b>{$_POST['username']}</b> berhasil ditambahkan!";
    } else {
        $msg = "Username tidak boleh kosong!";
    }
}

// Add Password
if (isset($_POST['tambah_password'])) {
    if (!empty($_POST['password'])) {
        $_SESSION['users']['p'][] = $_POST['password'];
        $msg = "Password berhasil ditambahkan!";
    } else {
        $msg = "Password tidak boleh kosong!";
    }
}

// Login
if (isset($_POST['login'])) {
    $login_user = $_POST['login_user'] ?? '';
    $login_pass = $_POST['login_pass'] ?? '';

    if (in_array($login_user, $_SESSION['users']['u']) &&
        in_array($login_pass, $_SESSION['users']['p'])) {

        $_SESSION['login'] = $login_user;
        $_SESSION['time'] = time();
        header("Location: index.php");
        exit();

    } else {
        $err = "<span style='color:red'>Username atau password salah!</span>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <style>
        body {
            font-family: Georgia, serif;
            padding: 20px;
        }
        .container {
            max-width: 450px;
            margin: auto;
        }
        input {
            padding: 8px;
            width: 100%;
            margin-bottom: 8px;
        }
        button {
            padding: 8px 12px;
        }
        .notif { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">

    <h2>Tambah Username & Password</h2>
    <form method="POST">
        <input name="username" placeholder="Masukkan Username">
        <input name="password" placeholder="Masukkan Password">
        <button name="tambah_username">Tambah Username</button>
        <button name="tambah_password">Tambah Password</button>
    </form>

    <div class="notif"><?= $msg ?></div>

    <h2>Login</h2></h2>
    <form method="POST">
        <input name="login_user" placeholder="Masukkan Username">
        <input type="password" name="login_pass" placeholder="Masukkan Password">
        <button name="login">Login</button>
    </form>

    <div class="error"><?= $err ?></div>

</div>

</body>
</html>
