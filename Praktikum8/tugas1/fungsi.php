<?php

function hitungKalkulator($angka1, $angka2, $operasi) {
    $hasil = "";
    switch ($operasi) {
        case '+':
            $hasil = $angka1 + $angka2;
            break;
        case '-':
            $hasil = $angka1 - $angka2;
            break;
        case '*':
            $hasil = $angka1 * $angka2;
            break;
        case '/':
            if ($angka2 != 0) {
                $hasil = $angka1 / $angka2;
            } else {
                $hasil = "Tidak dapat dibagi nol";
            }
            break;
        default:
            $hasil = "Operasi tidak dikenali";
    }
    return $hasil;
}
?>