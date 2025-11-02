<?php 
include_once("../conn/konfigurasi.php");

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($mysqli, $_GET['id']);
    $result = mysqli_query($mysqli, "SELECT * FROM barang WHERE id=$id");

    if (mysqli_num_rows($result) > 0) {
        $barang_data = mysqli_fetch_array($result);
        $nama = $barang_data['nama'];
        $harga = $barang_data['harga'];
        $jumlah = $barang_data['jumlah'];
        $gambar = $barang_data['gambar'];
    } else {
        header("location: ../index.php");
        exit();
    }
} else {
    header("location: ../index.php");
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Barang | CRUD PHP & Bootstrap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <style>
    .btn-pink {
      color: white;
      background-color: #FF69B4;
      border-color: #FF69B4;
    }
    .btn-pink:hover {
      color: white;
      background-color: #E05D9F;
      border-color: #E05D9F;
    }
    .card-header-pink {
      background-color: #FF69B4 !important;
      color: white;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="row"> 
      <div class="col-md-7">
        <div class="card shadow-lg border-0">
          <div class="card-header card-header-pink">
            <h4 class="mb-0">Edit Data Barang</h4>
          </div>
          <div class="card-body">
            <form action="../proses/proses_edit.php" method="POST" enctype="multipart/form-data">

              <div class="mb-3">
                <label class="form-label">ID Barang</label>
                <div><strong><span class="text-secondary fs-4"><?= $id ?></span></strong></div>
              </div>

              <input type="hidden" name="id" value="<?= $id ?>">
              <input type="hidden" name="gambar_lama" value="<?= $gambar ?>">

              <div class="mb-3">
                <label for="nama" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>" required>
              </div>

              <div class="mb-3">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="number" class="form-control" id="harga" name="harga" value="<?= $harga ?>" required min="100">
              </div>

              <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah Stok</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?= $jumlah ?>" required min="1">
              </div>

              <div class="mb-4">
                <label for="gambar" class="form-label">Gambar Barang (kosongkan jika tidak diubah)</label>
                <input type="file" class="form-control mb-2" id="gambar" name="gambar" accept="image/*">
                <small class="form-text text-muted">Gambar saat ini: <?= htmlspecialchars($gambar) ?></small>
                <div class="mt-2">
                  <img src="../uploads/<?= $gambar ?>" alt="Gambar saat ini" width="100px" style="object-fit: cover;">
                </div>
              </div>

              <a href="../index.php" class="btn btn-secondary">Batal</a>
              <button type="submit" name="update" class="btn btn-pink float-end">Update Barang</button>
            </form>
          </div>
        </div>
      </div>    
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
