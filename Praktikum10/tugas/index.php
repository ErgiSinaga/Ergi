<?php
session_start();
$auto_logout_time = 10;

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$login_time = $_SESSION['login_time'] ?? time();
$time_elapsed = time() - $login_time;

if ($time_elapsed >= $auto_logout_time) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}

$initial_remaining_time = $auto_logout_time - $time_elapsed;
header("Refresh: {$initial_remaining_time}; url=logout.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Index</title>
</head>
<body>
    <h1>Selamat Datang <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <p>Anda berhasil login!</p>
    
    <p>Sesi Anda akan berakhir dan di-logout otomatis dalam waktu: <span id="countdown"></span> detik.</p>
    <br>
    <a href="logout.php">Logout</a>

    <script>
        let timeleft = <?php echo $initial_remaining_time; ?>;
        const countdownElement = document.getElementById('countdown');
        const countdownTimer = setInterval(function(){
            if (timeleft <= 0) {
                clearInterval(countdownTimer);
                countdownElement.textContent = "0";
                window.location.href = 'logout.php';
            } else {
                countdownElement.textContent = timeleft;
            }
            timeleft -= 1;
        }, 1000);
    </script>
</body>
</html>