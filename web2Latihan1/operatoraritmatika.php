<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Aritmatika</title>
</head>

<body>

    <?php
    //operator aritmatika
     $result = 10 + 10;
     var_dump($result);
     echo "<br>";
     $result = 10 % 3;
     var_dump($result);  
     echo "<br>";
     echo "<br>";

     
     //operator penugasan aritmatika
     $total = 0;
     $buah = 20000;
     $ayam = 30000;
     $sayuran = 10000;

     $total += $buah;
     $total += $ayam;
     $total += $sayuran;

     var_dump($total);
     echo "<br>";
     echo "<br>";


     //operator perbandingan
     var_dump("10" == 10);
     echo "<br>";
     var_dump("10" === 10);
     echo "<br>";
     var_dump(10 > 9);
     echo "<br>";
     var_dump(10 >= 10);
     echo "<br>";
     echo "<br>";


     //operator logika
     var_dump(true && true);
     echo "<br>";
     var_dump(true && false);
     echo "<br>";
     var_dump(true || true);
     echo "<br>";
     var_dump(true xor true);
     echo "<br>";
     var_dump(!true);
   ?>
    
</body>
</html>