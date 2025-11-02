<?php
include_once("../conn/konfigurasi.php");

//jika tombol diklik di bagian button
if(isset($_POST['submit'])){
    $name   = $_POST['nama'];
    $email  = $_POST['email'];
    $mobile = $_POST['mobile'];

    $foto = "";

    //cek apakah ada foto yg diupload
    if(isset($_FILES['foto']) && $_FILES['foto']['name'] !=''){
        //ambil ekstensi dari gambar
        $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);

        //generate nama gambar(unik)
        $foto = uniqid() . '.' . $file_extension;

        //pindahkan gambar ke folder uploads/
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto);
    }

    //memasukkan data ke database
    $result = mysqli_query($mysqli, "INSERT INTO users(nama, email, mobile, foto) VALUES('$name', '$email', '$mobile', '$foto')");

    header("location: ../index.php");
}


?>