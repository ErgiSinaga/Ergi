<html>
    <head>
        <title>Kalkulator Suhu</title>
</head>
<body>
    <?php
        echo "<h1>Kalkulator Suhu</h1>";
        $inputSuhu = [0, 20, 50, 80];
        $konversiSuhu = 'Fahrenheit'; 
        foreach ($inputSuhu as $value) {
            $hasil;
            if ($konversiSuhu == 'Fahrenheit'){
                $hasil = $value * 9/5 + 32;
            } else if ($konversiSuhu == 'Reamur'){
                $hasil = $value * 4/5;
            }
            echo "Hasil $value C adalah $hasil $konversiSuhu <br>";
        }
    ?>
    </form>
    </body>
</html>
