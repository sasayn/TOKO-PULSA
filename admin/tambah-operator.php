<?php
include '../config/koneksi.php';

// Proses jika form disubmit
if (isset($_POST['nama_operator'])) {
    $nama_operator = htmlspecialchars($_POST['nama_operator']);

    // Simpan ke database
    $query = mysqli_query($koneksi, "INSERT INTO operator (nama_operator) VALUES ('$nama_operator')");

    if ($query) {
        echo "<script>alert('Operator berhasil ditambahkan'); window.location='daftar.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan operator');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Operator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fdf0f5;
            font-family: 'Segoe UI', sans-serif;
        }
        .card-custom {
            background-color: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(202, 138, 138, 0.05);
            padding: 30px;
            margin-top: 50px;
        }
        .btn-pink {
            background-color: #ff4b7d;
            color: white;
            border-radius: 10px;
            transition: 0.3s ease;
        }
        .btn-pink:hover {
            background-color: #e8436f;
        }
        label {
            font-weight: 600;
        }
        .form-control {
            border-radius: 10px;
        }
    </style>
</head>
<body>



    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-custom">
                <h3 class="text-center text-pink mb-4">Tambah Operator</h3>
                <form action="tambah-operator.php" method="POST">
                    <div class="mb-3">
                        <label for="nama_operator" class="form-label">Nama Operator</label>
                        <input type="text" class="form-control" id="nama_operator" name="nama_operator" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-pink py-2 fs-5">
                            Simpan Operator
                        </button>
                    </div>
                </form>
                <div class="container">
                    <!-- Tombol kembali -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="daftar.php" class="btn btn-pink px-4">Kembali </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
