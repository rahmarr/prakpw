<?php 

$databaseHost = "localhost";
$databaseUsername = "root";
$databasePassword = "";
$databaseName = "belajar_crud";

//membuat koneksi
$mysqli = mysqli_connect(
    $databaseHost,
    $databaseUsername,
    $databasePassword,
    $databaseName
);

//cek koneksi
if(!$mysqli){
    die("koneksi gagal" . mysqli_connect_error());
} else{
    echo "koneksi berhasillllllllll...";
}

?>