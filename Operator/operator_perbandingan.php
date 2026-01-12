<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Perbandingan</title>
</head>
<body>
    <!-- Operator Perbandingan -->
     <?php
    //  == Sama dengan
    // != Tidak sama dengan
    // === Identik
    // !== Tidak identik
    // > Lebih besar dari
    // < Lebih kecil dari
    // >= Lebih besar/sama
    // <= Lebih kecil/sama

    $a = 10;
    $b = 50;

    var_dump($a !== $b);

    if ($a < $b) {
        echo "10 lebih kecil dari 50";
    }else {
        echo "tidak valid";
    }
     ?>
    
</body>
</html>