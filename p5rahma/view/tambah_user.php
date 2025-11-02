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
                        <h3>tambah user</h3>
                        <form action="../proses/proses_add.php" method="POST" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label for="nama" class="form-label">nama lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>

                             <div class="mb-3">
                                <label for="email" class="form-label">email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                             <div class="mb-3">
                                <label for="mobile" class="form-label">no telp</label>
                                <input type="text" class="form-control" id="mobile" name="mobile" required>
                            </div>

                             <div class="mb-3">
                                <label for="foto" class="form-label">foto</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                            </div>

                            <button type="submit" name="submit" class="btn btn-success">kirim</button>

                        </form>
                    </div>
                </div>
            </div>    
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>