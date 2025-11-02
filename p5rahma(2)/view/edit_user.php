<?php 
include_once("../conn/konfigurasi.php");
if(isset($_GET['id'])){
    $id = $_GET['id'];

    //query ambil data
    $result = mysqli_query($mysqli, "SELECT * FROM users WHERE id=$id");

    $user_data = mysqli_fetch_array($result);

    $name = $user_data['nama'];
    $email = $user_data['email'];
    $mobile = $user_data['mobile'];
    $foto = $user_data['foto'];

}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>tambah user</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h4>edit user</h4>
                        <form action="../proses/proses_edit.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="hidden" name="foto_lama" value="<?= $foto ?>">

                            <div class="mb-3">
                                <label for="nama" class="form-label">nama lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?= $name ?>" required>
                            </div>

                             <div class="mb-3">
                                <label for="email" class="form-label">email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= $email ?>" required>
                            </div>

                             <div class="mb-3">
                                <label for="mobile" class="form-label">no telp</label>
                                <input type="text" class="form-control" id="mobile" name="mobile" value="<?= $mobile ?>" required>
                            </div>

                             <div class="mb-3">
                                <label for="foto" class="form-label">foto</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                            </div>

                            <button type="submit" name="update" class="btn btn-success">kirim</button>

                        </form>
                    </div>
                </div>
            </div>    
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>