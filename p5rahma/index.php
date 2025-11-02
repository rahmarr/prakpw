<?php 
//ambil koneksi
include_once("./conn/konfigurasi.php");

//query ambil data
$result = mysqli_query($mysqli, "SELECT * FROM users");

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container mt-5">
        <div class="card">

            <div class="card-body">
              <a href="./view/tambah_user.php" class="btn btn-sm btn-success">tambah user</a>
                <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Foto</th>
      <th scope="col">Nama</th>
      <th scope="col">Email</th>
      <th scope="col">No Telp</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
      <?php 
      $no = 1;
      while($user = mysqli_fetch_array($result)):
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td> 
          <img src="./uploads/<?= $user['foto'] ?>" alt="gambar" width="50px" height="50px" style="object-fit: cover;">
        </td>
        <td><?= $user['nama'] ?></td>
        <td><?= $user['email'] ?></td>
        <td><?= $user['mobile'] ?></td>
        <td>
          <a href="./view/edit_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-warning">edit data</a>
          <a href="./proses/proses_hapus.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-danger">hapus data</a>
        </td>
      </tr>
      <?php endwhile; ?>
  </tbody>
</table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>