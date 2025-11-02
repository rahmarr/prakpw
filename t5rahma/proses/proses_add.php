<?php
include_once("../conn/konfigurasi.php");

if(isset($_POST['submit'])){
    $nama   = mysqli_real_escape_string($mysqli, $_POST['nama']);
    $harga  = mysqli_real_escape_string($mysqli, $_POST['harga']);
    $jumlah = mysqli_real_escape_string($mysqli, $_POST['jumlah']);

    $gambar = "";

    if(isset($_FILES['gambar']) && $_FILES['gambar']['name'] !=''){
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);

        $gambar = uniqid('barang_') . '.' . $file_extension;
        
        $upload_path = "../uploads/" . $gambar; 

        if (!move_uploaded_file($file_tmp, $upload_path)) {
            $gambar = ""; 
        }
    }

    $query = "INSERT INTO barang(nama, harga, jumlah, gambar) VALUES('$nama', '$harga', '$jumlah', '$gambar')";
    $result = mysqli_query($mysqli, $query);

    if ($result) {
        header("location: ../index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($mysqli);
    }
}
?>