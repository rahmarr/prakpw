<?php 
    $success = false;
    $errors = [];
    $nama = "";
    $nim = "";
    $tugas = "";
    $uts = "";
    $uas = "";

    if(isset($_POST['daftar'])) {
        $nama = trim($_POST['nama']);
        $nim = trim($_POST['nim']);
        $tugas = trim($_POST['tugas']);
        $uts = trim($_POST['uts']);
        $uas = trim($_POST['uas']);

        //membuat validasi input
        if(empty($nama)){
            $errors[] = "Nama wajib diisi";
        }

        if(empty($nim)){
            $errors[] = "NIM wajib diisi";
        }

        if(empty($tugas)){
            $errors[] = "Nilai tugas wajib diisi";
        } elseif($tugas < 0 || $tugas > 100) {
            $errors[] = "Nilai tugas harus antara 0-100";
        }

        if(empty($uts)){
            $errors[] = "Nilai UTS wajib diisi";
        } elseif($uts < 0 || $uts > 100) {
            $errors[] = "Nilai UTS harus antara 0-100";
        }

        if(empty($uas)){
            $errors[] = "Nilai UAS wajib diisi";
        } elseif($uas < 0 || $uas > 100) {
            $errors[] = "Nilai UAS harus antara 0-100";
        }

        if(empty($errors)){
            $success = true;

            //menentukan nilai akhir
            $nilai_akhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);

            //menentukan status lulus
            if($nilai_akhir >= 55){
                $keterangan = "LULUS";
                $status_class = "lulus";
            } else {
                $keterangan = "TIDAK LULUS";
                $status_class = "tidak-lulus";
            }

            //menentukan grade
            if($nilai_akhir >= 85 && $nilai_akhir <= 100) {
                $grade = "A";
            } elseif($nilai_akhir >= 70 && $nilai_akhir < 85) {
                $grade = "B";
            } elseif($nilai_akhir >= 55 && $nilai_akhir < 70) {
                $grade = "C";
            } elseif($nilai_akhir >= 40 && $nilai_akhir < 55) {
                $grade = "D";
            } else {
                $grade = "E";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(255, 105, 180, 0.4);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }

        h2 {
            color: #ff1493;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .error {
            background: #ffe0f0;
            border-left: 4px solid #ff1493;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .error strong {
            color: #c2185b;
            display: block;
            margin-bottom: 10px;
        }

        .error ul {
            margin-left: 20px;
            color: #d81b60;
        }

        .error li {
            margin: 5px 0;
        }

        .success {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.2);
        }

        .success h2 {
            color: #ff1493;
            margin-bottom: 25px;
            font-size: 24px;
        }

        .success p {
            margin: 12px 0;
            font-size: 16px;
            color: #333;
            padding: 10px;
            background: white;
            border-radius: 8px;
            border-left: 4px solid #ff69b4;
        }

        .success strong {
            color: #ff1493;
            display: inline-block;
            min-width: 130px;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .lulus {
            background: #ff69b4;
            color: white;
        }

        .tidak-lulus {
            background: #e91e63;
            color: white;
        }

        .grade-box {
            display: inline-block;
            background: linear-gradient(135deg, #ff1493 0%, #ff69b4 100%);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            text-align: center;
            line-height: 60px;
            font-size: 28px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.4);
        }

        form {
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #ff1493;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: capitalize;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ffc0cb;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #ff69b4;
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.3);
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #ff1493 0%, #ff69b4 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 20, 147, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .nilai-akhir-highlight {
            background: linear-gradient(135deg, #ff1493 0%, #ff69b4 100%) !important;
            color: white !important;
            font-size: 18px;
            font-weight: bold;
            border-left: none !important;
        }

        .nilai-akhir-highlight strong {
            color: white !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2> Formulir Mahasiswa</h2>

        <?php if(!empty($errors)): ?>
            <div class="error">
                <strong> Terjadi Kesalahan:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>                

        <?php if($success): ?>
        <div class="success">
            <h2> Data Mahasiswa</h2> 
            <p><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
            <p><strong>NIM:</strong> <?= htmlspecialchars($nim) ?></p>
            <p><strong>Nilai Tugas:</strong> <?= $tugas ?></p>
            <p><strong>Nilai UTS:</strong> <?= $uts ?></p>
            <p><strong>Nilai UAS:</strong> <?= $uas ?></p>
            <p class="nilai-akhir-highlight"><strong>Nilai Akhir:</strong> <?= number_format($nilai_akhir, 2) ?></p>
            <p><strong>Grade:</strong> <span class="grade-box"><?= $grade ?></span></p>
            <p><strong>Status:</strong> <span class="status-badge <?= $status_class ?>"><?= $keterangan ?></span></p>
        </div>
        <?php else: ?>
        <form method="post" action="">
            <div class="form-group">
                <label> Nama Lengkap:</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($nama); ?>" placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label> NIM:</label>
                <input type="number" name="nim" value="<?= htmlspecialchars($nim); ?>" placeholder="Masukkan NIM">
            </div>

            <div class="form-group">
                <label> Nilai Tugas (0-100):</label>
                <input type="number" name="tugas" value="<?= htmlspecialchars($tugas); ?>" placeholder="Masukkan nilai tugas" min="0" max="100">
            </div>

            <div class="form-group">
                <label> Nilai UTS (0-100):</label>
                <input type="number" name="uts" value="<?= htmlspecialchars($uts); ?>" placeholder="Masukkan nilai UTS" min="0" max="100">
            </div>

            <div class="form-group">
                <label> Nilai UAS (0-100):</label>
                <input type="number" name="uas" value="<?= htmlspecialchars($uas); ?>" placeholder="Masukkan nilai UAS" min="0" max="100">
            </div>

            <button type="submit" name="daftar"> Kirim Data</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>