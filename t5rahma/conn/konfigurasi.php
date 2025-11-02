<?php 
$databaseHost = "localhost";
$databaseUsername = "root";
$databasePassword = "";
$databaseName = "php_barang";

$mysqli = mysqli_connect(
    $databaseHost,
    $databaseUsername,
    $databasePassword,
    $databaseName
);

if(!$mysqli){
    die("Koneksi gagal: " . mysqli_connect_error());
} 
?>