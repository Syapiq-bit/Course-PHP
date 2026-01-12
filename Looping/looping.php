<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Looping</title>
</head>
<body>
    <!-- Looping digunakan untuk mengeksekusi
      blok kode berulang kali selama kondisi tertentu
      terpenuhi -->

      <!-- while loop = mengeksekusi blok kode 
       selama kondisi tertentu bernilai true -->
       <?php
       $i =1;
       while ($i <= 5) {
        echo "Nomor: $i <br> ";
        $i++;
       }
    //    Loop ini akan menampilkan
    // angka 1 hingga 5 karena kondisi bernilai true

    ?>
    <?php
    // do-while loop = blok kode yang di esksekusi 
    // setidaknya sekali,bahkan jika kondisinya false
    $i =1;
     do{
        echo "Nomor: $i <br>";
        $i++;

     }while ($i <= 5);
    ?>

    <?php
    // for loop
    // Digunakan ketika anda tahu sebelumnya
    // berapa kali loop perlu dijalankan

    $i = 10;

    for ( $i = 1; $i <= 10; $i++){
        echo "Nomor: $i <br>";
    }
    ?>

    <?php
    // foreach loop
    // Digunakan untuk mengulang setiap
    // elemen dari array

    $buah = array("apel","pisang","anggur");

    foreach($buah as $food){
        echo "Buah: $food <br>";
    }
    ?>

    <?php
    // break dan continue 
    // break digunakan untuk menghentikan
    // eksekusi loop secara langsung

    // continue digunakan untuk 
    // melewatkan sisa kode dalam loop
    // pada iterasi tertentu dan langsung 
    // melanjutkan ke iterasi berikutnya
    $i =1;

    for ( $i =1; $i <=10; $i++){
        if ( $i == 10 ){
            break;
            // ketika $i mencapai 5, loop akan di paksa untuk berhenti

        }
        echo $i ."<br>";
    }
    ?>

    <?php
    $i = 1;
    for ($i = 1; $i <= 10; $i++){
        if ($i == 5){
            continue;
            // ketika $i mencapai 5, loop akan di paksa untuk berjalan

        }
        echo $i ."<br>";
    }

    ?>
</body>
</html>