<?php

require_once 'fungsi.php';

$angka1 = isset($_GET['angka1']) ? $_GET['angka1'] : '';
$angka2 = isset($_GET['angka2']) ? $_GET['angka2'] : '';
$operasi = isset($_GET['operasi']) ? $_GET['operasi'] : '';
$hasil = '';

if ($operasi !== '') {
    $a = is_numeric($angka1) ? (float)$angka1 : 0;
    $b = is_numeric($angka2) ? (float)$angka2 : 0;
    $hasil = hitungKalkulator($a, $b, $operasi);
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Kalkulator Sederhana</title>
    </head>
<body>
    <h1>Kalkulator PHP</h1>

    <form action="kalku.php" method="GET">
        <table>
            <tr>
                <td>Angka pertama</td>
                <td>
                    <input type="text" name="angka1" value="<?php echo htmlspecialchars($angka1); ?>">
                </td>
            </tr>

            <tr>
                <td>Angka kedua</td>
                <td>
                    <input type="text" name="angka2" value="<?php echo htmlspecialchars($angka2); ?>">
                </td>
            </tr>

            <tr>
                <td>Hasil</td>
                <td>
                    <input type="text" name="hasil" value="<?php echo htmlspecialchars($hasil); ?>" readonly>
                </td>
            </tr>

            <tr>
                <td></td> <td>
                    <button type="submit" name="operasi" value="+">+</button>
                    <button type="submit" name="operasi" value="-">-</button>
                    <button type="submit" name="operasi" value="*">x</button>
                    <button type="submit" name="operasi" value="/">/</button>
                </td>
            </tr>
        </table>
    </form>

    </body>
</html>