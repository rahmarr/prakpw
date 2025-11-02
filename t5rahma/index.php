<?php 
include_once("./conn/konfigurasi.php");
$result = mysqli_query($mysqli, "SELECT * FROM barang ORDER BY id DESC");
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Barang | CRUD PHP & Bootstrap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <style>
    .card-img-top {
      height: 200px;
      object-fit: cover;
    }
    .card {
      transition: transform 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .text-pink {
      color: #FF69B4 !important;
    }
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
    .badge-pink {
      background-color: #FF69B4 !important;
      color: white;
    }
    .alert-pink {
      color: #8A3B60;
      background-color: #FFE4F1;
      border: 1px solid #FF69B4;
    }
  </style>
</head>

<body>
  <div class="container mt-5">
    <h1 class="text-center mb-4 text-pink">Data Stok Barang</h1>
    <hr>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <a href="./view/tambah_barang.php" class="btn btn-lg btn-pink shadow">+ Tambah Barang Baru</a>
      <p class="mb-0 text-muted">Total data: <?= mysqli_num_rows($result); ?> barang</p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php 
      $no = 1;
      if (mysqli_num_rows($result) > 0):
          while($barang = mysqli_fetch_array($result)):
      ?>
      <div class="col">
        <div class="card h-100 shadow border-0">
          <img src="./uploads/<?= $barang['gambar'] ?? 'default.jpg' ?>" class="card-img-top" alt="Gambar <?= htmlspecialchars($barang['nama']) ?>">
          <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="card-title text-dark mb-0"><b><?= htmlspecialchars($barang['nama']) ?></b></h5>
              <span class="badge bg-secondary"><?= $no++ ?></span>
            </div>

            <ul class="list-group list-group-flush mb-3 flex-grow-1">
              <li class="list-group-item d-flex justify-content-between align-items-center">
                Harga:
                <span class="badge badge-pink">Rp <?= number_format($barang['harga'], 0, ',', '.') ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                Jumlah:
                <span class="badge badge-pink"><?= $barang['jumlah'] ?></span>
              </li>
            </ul>

            <div class="mt-auto d-flex justify-content-between">
              <a href="./view/edit_barang.php?id=<?= $barang['id'] ?>" class="btn btn-sm btn-pink w-50 me-2">Edit</a>
              <a href="./proses/proses_hapus.php?id=<?= $barang['id'] ?>" class="btn btn-sm btn-pink w-50" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
            </div>
          </div>
        </div>
      </div>
      <?php 
          endwhile;
      else:
      ?>
      <div class="col-12">
        <div class="alert alert-pink text-center fw-semibold" role="alert">
          Belum ada data barang. Silakan <a href="./view/tambah_barang.php" class="text-pink text-decoration-none fw-bold">tambah barang baru</a>.
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="py-5"></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
