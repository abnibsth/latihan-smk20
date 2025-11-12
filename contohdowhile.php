<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Menggunakan DO WHILE</title>
</head>
<body>
    Menggunakan DO WHILE
    <br>

    <?php
    $jumlah = 5;
    do {
        echo $jumlah++;
        echo "<br>";
    } while ($jumlah <= 10);
    ?>
</body>
</html>