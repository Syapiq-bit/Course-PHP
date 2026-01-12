<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manipulasi String</title>
</head>
<body>
    <!-- Penggabungan String (Concatenation) -->
     <!-- Contoh Metode Ke-1 -->
     <?php
     $nama_depan = "John";
     $nama_belakang = "Doe";
     $nama_lengkap = $nama_depan ." ". $nama_belakang;
     echo ("$nama_lengkap <br>");
     ?>

     <!-- Contoh Metode Ke-2 -->
      <?php
      $nama_depan = "Syafiq";
      $nama_belakang = "Labib";
      $nama_lengkap = "$nama_depan $nama_belakang";


      echo ("$nama_lengkap <br>");
      ?>

      <!-- Fungsi String Lain -->
       <?php
       $kalimat = "Saya Suka Belajar PHP dan Javscript";
    //    str_replace digunakan untuk mengganti substring tertentu dalam sebuah string
       $newtext = str_replace( $kalimat ,"PHP", "Javascript");
       echo("$newtext <br>");
    //    strlen($string) menghitung panjang string
    $panjang = strlen($kalimat);
    echo ("$panjang <br>");
// strtoupper mengubah seluruh huruf menjadi huruf besar
    $besar = strtoupper($kalimat);
    echo ("$besar <br>");

// strtolower mengubah seluruh huruf menjadi huruf besar
    $kecil = strtolower($kalimat);
    echo ("$kecil <br>");
// substr($string, start , length) mengambil sebagian string
$select = substr($kalimat,0,7);
echo ("$select");

       ?>
    
</body>
</html> 