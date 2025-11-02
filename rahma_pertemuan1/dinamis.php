<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ama</title>
</head>
<body>
    <h1>inputan nama anda:</h1>
    <form action="" method="POST">
        <input type="text" placeholder="masukkan nama anda" name="nama">
        <button type="submit">kirim</button>
    </form>

    <?php
        if(isset($_POST["nama"])){
            $nama = $_POST["nama"];
            echo "halo <b>$nama</b>";
            echo "<br>";
            echo "selamat datang <b>$nama</b>";
        }
    ?>
</body>
</html>