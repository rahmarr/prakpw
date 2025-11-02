<?php
include_once("../conn/konfigurasi.php");

//jika tombol diklik di bagian button
if(isset($_POST['update'])){
    $id          = $_POST['id'];
    $foto_lama   = $_POST['foto_lama'];
    $name        = $_POST['nama'];
    $email       = $_POST['email'];
    $mobile      = $_POST['mobile'];

    $foto = $foto_lama;

    //cek apakah ada foto yg diupload
    if(isset($_FILES['foto']) && $_FILES['foto']['name'] !=''){
        //ambil ekstensi dari gambar
        $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);

        //generate nama gambar(unik)
        $foto = uniqid() . '.' . $file_extension;

        //pindahkan gambar ke folder uploads/
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto);
    }

    //membuat query update data
    $result = mysqli_query($mysqli, "UPDATE users SET nama='$name', email='$email', mobile='$mobile', foto='$foto' WHERE id=$id");

    header("location: ../index.php");
}


?>