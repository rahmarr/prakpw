<?php
    $nama = "rahma";
    $nim = 2306146;
    $jurusan = "teknik informatika";
    $hobi = ["menonton drakor, bermain game"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>nama: <?= $nama; ?> </p>
    <p>nim: <?= $nim; ?> </p>
    <p>jurusan: <?= $jurusan; ?> </p>

    <p>hobi:  </p>
    <ul>
        <?php foreach ($hobi as $h): ?>
            <li> <?= $h ?> </li>
        <?php endforeach ?>
    </ul>
</body>
</html>