<!DOCTYPE html>
<html>
    <head>
        <title>Percobaan 4 - Function & Statements</title>
    </head>
<body>
    <?php
    function text(){
        echo "Hello World!<br><br>";
    }
    text();

    function olahraga($sport){
        echo "Saya bermain $sport <br>";
    }
    olahraga("Sepak Bola");
    olahraga("Bola Basket");
    olahraga("Bulu Tangkis");
    olahraga("Voli");
    olahraga("Golf<br>");

    function penjumlahan(int $a, int $b){
        return $a + $b;
    }
    echo penjumlahan(5 , 2) . "<br>";

    function tambah_dua(&$value){
        $value += 2;
    }
    $num = 4;
    tambah_dua($num);
    echo $num . "<br><br>";

    function lahir(&$bulanKelahiran){
        switch ($bulanKelahiran){
            case "Januari":
                echo "Anda lahir di bulan Januari";
                break;
            case "Februari":
                echo "Anda lahir di bulan Februari";
                break;
            case "Maret":
                echo "Anda lahir di bulan Maret";
                break;
            default:
                echo "Bulan kelahiran anda bukan Januari, Februari, atau Maret";
        }
    }
    $bulan = "November";
    echo lahir($bulan);
    ?>
</body>
</html>