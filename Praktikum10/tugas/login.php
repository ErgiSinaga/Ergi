<?php
session_start();
$error = $timeout_message = $success_message = '';

if (isset($_POST['set_username'])) {
    if (!empty($_POST['set_username'])) {
        $_SESSION['registered_username'] = $_POST['set_username'];
        $success_message = "Username " . htmlspecialchars($_POST['set_username']) . " Berhasil disimpan ke Session.";
    } else {
        $error = "Username tidak boleh kosong!";
    }
}

if (isset($_POST['set_password'])) {
    if (!empty($_POST['set_password'])) {
        $_SESSION['registered_password'] = $_POST['set_password'];
        $success_message = "Password berhasil disimpan ke Session.";
    } else {
        $error = "Password tidak boleh kosong!";
    }
}

if (isset($_POST['login'])) {
    $username_input = $_POST['username'] ?? '';
    $password_input = $_POST['password'] ?? '';
    $registered_username = $_SESSION['registered_username'] ?? '';
    $registered_password = $_SESSION['registered_password'] ?? '';

    if ($username_input === $registered_username && $password_input === $registered_password && !empty($registered_username)) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username_input;
        $_SESSION['login_time'] = time();
        header("Location: index.php");
        exit;
    } else {
        $error = "Login Gagal. Pastikan Anda sudah 'Tambahkan Username/Password' dan input Anda benar.";
    }
}

if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
    $timeout_message = 'Session anda telah expired, silakan login kembali.';
}

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Set Session & Login</title>
    <style>
        body { font-family: timesnew roman, serif;}
        h1 { margin-top: 30px; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <?php if ($success_message): ?><p class="success"><?php echo $success_message; ?></p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>

    <h1>Tambahkan Username!</h1>
    <form method="POST" action="login.php">
        <input type="text" name="set_username" placeholder="Username">
        <input type="submit" value="Tambah Username">
    </form>

    <h1>Tambahkan Password!</h1>
    <form method="POST" action="login.php">
        <input type="password" name="set_password" placeholder="Password">
        <input type="submit" value="Tambah Password">
    </form>
    
    <h1>Silakan Login!</h1>
    
    <?php if ($timeout_message): ?>
        <p class="error"><?php echo $timeout_message; ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        Username <input type="text" name="username"><br>
        Password <input type="password" name="password"><br><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>