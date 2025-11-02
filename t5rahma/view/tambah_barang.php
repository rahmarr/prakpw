<?php 
include_once("../conn/konfigurasi.php"); 

$query = mysqli_query($mysqli, "SELECT MAX(id) AS last_id FROM barang");
$data = mysqli_fetch_assoc($query);
$next_id = $data['last_id'] + 1;
if ($next_id == 0) {
  $next_id = 1;
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Barang | CRUD PHP & Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      .btn-pink {color: white;background-color: #FF69B4;border-color: #FF69B4;}
      .btn-pink:hover {color: white;background-color: #E05D9F;border-color: #E05D9F;}
      .card-header-pink {background-color: #FF69B4 !important;color: white;}
    </style>
  </head>
  <body>
    <div class="container mt-5">
      <div class="row"> 
        <div class="col-md-7">
          <div class="card shadow-lg border-0">
            <div class="card-header card-header-pink">
              <h4 class="mb-0">Input Data Barang Baru</h4>
            </div>
            <div class="card-body">
              <form action="../proses/proses_add.php" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                  <label for="id_barang" class="form-label text-muted">ID Barang (Otomatis)</label>
                  <input type="text" class="form-control" id="id_barang" value="<?= $next_id ?>" disabled>
                </div>

                <div class="mb-3">
                  <label for="nama" class="form-label">Nama Barang</label>
                  <input type="text" class="form-control" id="nama" name="nama" required>
                </div>

                <div class="mb-3">
                  <label for="harga" class="form-label">Harga (Rp)</label>
                  <input type="number" class="form-control" id="harga" name="harga" required min="100">
                </div>

                <div class="mb-3">
                  <label for="jumlah" class="form-label">Jumlah Stok</label>
                  <input type="number" class="form-control" id="jumlah" name="jumlah" required min="1">
                </div>

                <div class="mb-4">
                  <label for="gambar" class="form-label">Gambar Barang</label>
                  <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
                  <small class="form-text text-muted">Maksimal ukuran file: 2MB</small>
                </div>

                <a href="../index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" name="submit" class="btn btn-pink float-end">Simpan Barang</button>

              </form>
            </div>
          </div>
        </div>    
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
