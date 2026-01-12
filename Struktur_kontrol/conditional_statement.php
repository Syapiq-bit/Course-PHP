<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditional Statement</title>
</head>
<body>
    <!-- Conditional Statement digunakan  untuk melakukan
     tindakan tertentu berdasarkan kondisi tertentu  -->

     <!-- if Statement = Jika -->
      <!-- else Statement = Maka -->
       <!-- else if Statement = Jika -> Maka  -->
      <!-- Switch Statement struktur percabangan yg 
       di gunakan untuk memilih satu dari banyak 
       kondisi berdasarkan nilai tertentu-->
       <?php
    //    Statement

    // If Statement

    $nilai = 80;
    if (  $nilai >= 90) {
        echo "Anda Mendapat Nilai A <br>";
    }else if ( $nilai >= 80 ){
        echo "Anda Mendapat Nilai B";

    }else if ( $nilai >= 50) {
        echo "Anda Mendapat Nilai C";
    }else {
        echo "Anda Tidak Lulus";
    }
       ?>
       <?php
       $warna = "kuning";

       switch ($warna) {
        case "merah";
        echo "Warna Merah adalah warna yang indah";
        break;
        case "biru";
        echo "Warna biru adalah warna yang bagus";
        break;
        case "kuning";
        echo "Warna kuning adalah warna yang cerah";
        break;
        default:
        echo "Warna kesukaan anda tidak ada";
       }
       ?>
    
</body>
</html>