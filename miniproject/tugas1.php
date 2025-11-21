<html>
<head>
    <title>Daftar Belanja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Program Daftar Belanja</h1>

    <form method="post">
        Nama Barang: <input type="text" name="barang" required>
        Harga: <input type="number" name="harga" required>
        <button type="submit">Tambah</button>
    </form>
    <br>

    <?php

    if (!isset($_SESSION['belanja'])) {
        $_SESSION['belanja'] = [];
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $barang = $_POST['barang'];
        $harga = $_POST['harga'];

        $_SESSION['belanja'][] = ["barang" => $barang, "harga" => $harga];
    }

    if (!empty($_SESSION['belanja'])) {
        echo "<h2>Daftar Belanja:</h2>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>No</th><th>Barang</th><th>Harga</th></tr>";

        $total = 0;
        $no = 1;
        foreach ($_SESSION['belanja'] as $item) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $item['barang'] . "</td>";
            echo "<td>Rp " . number_format($item['harga'], 0, ',', '.') . "</td>";
            echo "</tr>";
            $total += $item['harga'];
        }

        echo "<tr><td colspan='2'><b>Total</b></td><td><b>Rp " . number_format($total, 0, ',', '.') . "</b></td></tr>";
        echo "</table>";
        echo "<br><a href='?reset=1'>Reset Daftar</a>";
    }

    if (isset($_GET['reset'])) {
        unset($_SESSION['belanja']);
        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
        exit;
    }
    ?>
</body>
</html>
