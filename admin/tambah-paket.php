<?php
include '../config/koneksi.php';


if (isset($_POST['simpan'])) {
    $nama_operator = $_POST['id_operator'];
    $nominal       = $_POST['nominal'];
    $harga         = $_POST['harga'];

    $query = mysqli_query($koneksi, "INSERT INTO paket (id_operator, nominal, harga) 
                                     VALUES ('$nama_operator', '$nominal', '$harga')");

    if ($query) {
        echo "<script>
                alert('Paket berhasil ditambahkan');
                window.location.href='daftar.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambahkan paket');
                window.location.href='tambah-paket.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Paket Pulsa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff0f6;
            font-family: 'Segoe UI', sans-serif;
        }
        .card-custom {
            margin-top: 50px;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.05);
        }
        .btn-pink {
            background-color: #ff4b7d;
            color: white;
            border-radius: 10px;
        }
        .btn-pink:hover {
            background-color: #e8436f;
        }
    </style>
</head>
<body>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-custom">
                <h3 class="text-center mb-4 text-pink">Tambah Paket Pulsa</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label for="nominal" class="form-label fw-semibold">Nominal</label>
                        <input type="text" class="form-control" id="nominal" name="nominal" placeholder="Contoh: 10000" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label fw-semibold">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" placeholder="Contoh: Rp.12.000" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="simpan" class="btn btn-pink fs-5">Simpan Paket</button>
                    </div>
                </form>
                <div class="container">
                    <div class="d-flex justify-content-end mt-4">
                        <a href="daftar.php" class="btn btn-pink">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
