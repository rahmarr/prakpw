<?php 
include_once("../conn/konfigurasi.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];

    //query hapus data
    mysqli_query($mysqli, "DELETE FROM users WHERE id=$id");

    header("location: ../index.php");
    exit();
}
?>