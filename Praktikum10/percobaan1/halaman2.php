<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Percobaan 1</title>
</head>

<body>
    <h1>Hasil kiriman session pada halaman 1</h1>
    <?php 
    echo "<h2>Username session di halaman 2: </h2>";
    echo $_SESSION['username'];
    echo "<br><br>";
    ?>
    <a href="halaman1.php">Kembali ke halaman 1</a>
</body>
</html>