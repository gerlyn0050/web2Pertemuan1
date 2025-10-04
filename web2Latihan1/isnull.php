<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Is Null</title>
</head>

<body>
    <?php
    $nama = "gerlyn";
    unset($nama);
    var_dump(isset($nama));
    
    echo "<br>";
    $nama = "gerlyn";
    var_dump(isset($nama));
    ?>
    
</body>
</html>