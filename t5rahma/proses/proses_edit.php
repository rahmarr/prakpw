<?php
include_once("../conn/konfigurasi.php");

if(isset($_POST['update'])){
    $id          = mysqli_real_escape_string($mysqli, $_POST['id']);
    $gambar_lama = mysqli_real_escape_string($mysqli, $_POST['gambar_lama']);
    $nama        = mysqli_real_escape_string($mysqli, $_POST['nama']);
    $harga       = mysqli_real_escape_string($mysqli, $_POST['harga']);
    $jumlah      = mysqli_real_escape_string($mysqli, $_POST['jumlah']);

    $gambar = $gambar_lama;

    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0 && $_FILES['gambar']['name'] !=''){
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);

        $gambar_baru = uniqid('barang_') . '.' . $file_extension;
        $upload_path = "../uploads/" . $gambar_baru;

        if (move_uploaded_file($file_tmp, $upload_path)) {
            if (!empty($gambar_lama) && file_exists("../uploads/" . $gambar_lama) && $gambar_lama != 'default.jpg') {
                 unlink("../uploads/" . $gambar_lama);
            }
            $gambar = $gambar_baru;
        }
    }

    $query = "UPDATE barang SET nama='$nama', harga='$harga', jumlah='$jumlah', gambar='$gambar' WHERE id=$id";
    $result = mysqli_query($mysqli, $query);

    if ($result) {
        header("location: ../index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($mysqli);
    }
}
?>