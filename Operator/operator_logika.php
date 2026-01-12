<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Logika</title>
</head>
<body>
    <!-- Operator Logika -->
     <!-- Digunakan dalam pemrograman
      untuk melakukan operasi logika 
      pada dua atau leboh nilai atau 
      ekspresi. Operator ini sangat berguna 
      ketika ingin mengontrol aliran program 
      berdasarkan  kondisi tertentu-->

      <?php
    //   && AND Mengembalikan true jika kedua operand bernilai true
    // || OR mengembalikan true jika sudah satu operand bernilai true
    // ! NOT mengembalikan true jika operand bernilai false dan sebaliknya
    // xor XOR mengembalikan true jika hanya satu operand bernilai true, tapi bukan keduanya

    $a = true;
    $b = false;


      ?>   
      <ul>
        <li>$a && $b = <?php var_dump($a&&$b) ?></li>
        <li>$a || $b = <?php var_dump($a||$b) ?></li>
        <li> !$a = <?php var_dump(!$a) ?></li>
        <li>$a xor $b = <?php var_dump($a xor $b) ?></li>
      </ul>  
</body>
</html>