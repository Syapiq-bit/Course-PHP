<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Function</title>
</head>
<body>
    <!-- Fungsi adalah blok kode 
     untuk melakukan tugas tertentu dan dapat
     dipanggil berulang kali dalam proram. penggunaan
     fungsi memudahkan pegelolaan kode, menghindari 
     pengulangan, dan meningkatkan keterbacaan. -->
     <?php
     function salam(){
        echo "Halo, Selamat datang!" ."<br>";
     }
     salam();
    //  Memanggil fungsi salam
     ?>
    

    <?php
    // Parameter dalam fungsi
    function hitung($a, $b){
        $hasil = $a + $b;
        echo "Hasil Penjumlahan: $hasil";


    }
    hitung(5,3);
    ?>

    <?php
    // nilai kembalian return function
    function luasPersegi($sisi){
        return $sisi * $sisi ; 
    }

    $luas = luasPersegi(4);
    echo "Luas persegi: $luas";
    ?>
</body>
</html>