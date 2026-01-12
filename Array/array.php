<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>
</head>
<body>
    <!-- Array adalah sebuah variabel
     yg dapat menyimpan lebih dari satu nilai
     dalam satu variabel. ini sangat berguna jika anda
     perlu mengelompokkan data yang terkait. dalam php
     array di definisikan  dengan tanda kurung siku [] atau
     fungsi array() untuk mengakses elemen di dalam array biasa
     (indeks numerik) kita menggunakan nomor indeks,
     indeks di mulai dari 0 bukan 1 -->

     <?php 
     $buah = ["apel","pisang","anggur"];
     echo $buah[0];
     echo $buah[1];
     ?>
     <?php
     $buah = array("apel","pisang","jeruk");
     foreach ($buah as $food){
        echo "Buah: $food";
     }
     ?>

     <!-- Asosiatif Array -->
      <!-- Array asosiatif adalah array yg menggunakankunci (key)
       yang di atur secara manual,bukan indeks numerik, kunci dapat berupa string --
       atau angka
       dalam array asosiatif, kita menggunakan kunci(key) untuk mengakses nilai
       yg terkait dengan kunci tersebut-->

       <?php
       $umur = [
        "Andi" => 25,
        "Budi" => 30,
        "Reza" => 13,
       ];
       echo $umur["Andi"];
       echo $umur["Budi"]; 
       ?>

       <!-- Array Multidimensi -->
        <!-- adalah array yang memiliki --array di dalamnya
         ini bisa digunakan untukk menyimpan data dalam bentuk
         tabel datau struktur yang lebih kompleks -->

         <!-- array multidimensi menggunakan dua atau lebih indeks untukmengakses elemen di dalamnya.
          indeks pertama merujuk pada array utama,sedangkan indeks kedua merujuk
          pada elemen dalam array tersebut 
          -->
          <?php
          $data =[
            ["Andi",25,"Jakarta"],
            ["Budi",30,"Bandung"],
            ["Reza",13,"Surabaya"],
          ];
          echo $data[2][0];
          echo $data[1][2];
          ?>
    

    <!-- Fungsi fungsi Array  -->
     <!-- Sorting Array -->
      <?php
    //   Sorting Array sort()
      $angka = [4,3,2,1];
      sort($angka);
    //   array_merge() Menggabungkan array
    $buah1 = ["Apel","Jeruk"];
    $buah2 = ["Anggur","Persik"];
    $gabungan = array_merge($buah1,$buah2);
 
    
      ?>
      <?php
         // Count() Berfungsi Untuk Menghitung Jumlah Elemen
         $buah = ["Apel","Pisang","Jeruk"];
         echo count($buah);

      ?>
      <?php
    //   in_array() Berfungsi Untuk Mengecek elemen di dalam array
      $buah = ["Apel","Pisang","Jeruk"];
      if (in_array("Apel",$buah)){
        echo "Apel ditemukan!";
      }
      ?>
      <?php
      
      ?>
</body>
</html>