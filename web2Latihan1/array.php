<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>
</head>

<body>
    <?php
    //array
    $values = array(1, 2, 3, 4);
    $prodi = ["SI" , "TI" , "BD"];
    var_dump($values);
    echo "<br>";
    var_dump($prodi);
    echo "<br>";
    echo "<br>";


    //operasi array
    $prodi = ["TI" , "SI" , "BD"];
    var_dump($prodi[0]);
    echo "<br>";
    $prodi[0] = "TI";
    var_dump($prodi);
    echo "<br>";
    unset ($prodi[1]);
    var_dump($prodi);
    echo "<br>";
    $prodi[] = "SI";
    var_dump($prodi);
    echo "<br>";
    var_dump(count($prodi));
    echo "<br>";
  

    // membuat map
    $gerlyn = array (
        "id" => "gerlyn",
        "nama" => "Gerlyn Najwa",
        "age" => 30
    );

    $budi = [
        "id" => "budi",
        "nama" => "Budi  Santoso",
        "age" => 35
    ];
    echo "<br>";

    //array didalam array
    $gerlyn = array(
        "id" => "gerlyn",
        "nama" => "Gerlyn Najwa",
        "age" => 30,
        "homebase" => [
            "prodi" => "Teknik Informatika",
            "fakultas" => "FIT"

        ]
        );
        var_dump($gerlyn);
   ?>
</body>
</html>