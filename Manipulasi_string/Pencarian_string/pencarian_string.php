<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian String</title>
</head>
<body>
    <!-- Pencarian String -->
    <!-- Proses menemukan posisi atau keberadaan substring
     di dalam string utama.PHP menyediakan beberapa fungsi
     seperti strpos() dan strrpos(). -->

     <?php
    /* Fungsi strpos() untuk mencari 
    substring "PHP" 
    di dalam $kalimat dan mengembalikan 
    posisi pertama yang di 
    temukan yaitu "P" */
     $kalimat = "Belajar PHP di Kenapa Coding";
    //  mencari kata "PHP"
     $posisi = strpos($kalimat, "PHP") ; 
     echo $posisi;
     ?>

     <?php
    /*  Fungsi strrpos() 
    untuk mencari posisi terakhir substring 
    "PHP" di dalam $kalimat  */

    $kalimat = "saya sedang belajar PHP";
    // mencari kata "PHP
    $posisi = strrpos($kalimat, "PHP");
    echo $posisi;
     ?>
</body>
</html>