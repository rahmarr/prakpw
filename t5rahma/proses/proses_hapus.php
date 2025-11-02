<?php 
include_once("../conn/konfigurasi.php");

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($mysqli, $_GET['id']);

    $query_gambar = mysqli_query($mysqli, "SELECT gambar FROM barang WHERE id=$id");
    $data_gambar = mysqli_fetch_assoc($query_gambar);
    $gambar_lama = $data_gambar['gambar'];

    $result = mysqli_query($mysqli, "DELETE FROM barang WHERE id=$id");

    if ($result) {
         if (!empty($gambar_lama) && file_exists("../uploads/" . $gambar_lama) && $gambar_lama != 'default.jpg') {
             unlink("../uploads/" . $gambar_lama);
         }
        header("location: ../index.php");
        exit();
    } else {
        echo "Error saat menghapus: " . mysqli_error($mysqli);
    }
}
?>