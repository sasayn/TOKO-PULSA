<?php
include '../config/koneksi.php';

// Ambil ID operator dari URL
if (isset($_GET['id_operator'])) {
    $id_operator = $_GET['id_operator'];

    // Ambil data operator berdasarkan ID
    $query = mysqli_query($koneksi, "SELECT * FROM operator WHERE id_operator = '$id_operator'");
    $data = mysqli_fetch_assoc($query);
}

// Simpan perubahan jika form disubmit
if (isset($_POST['nama_operator'])) {
    $id_operator = $_POST['id_operator'];
    $nama_operator = htmlspecialchars($_POST['nama_operator']);

    $update = mysqli_query($koneksi, "UPDATE operator SET nama_operator = '$nama_operator' WHERE id_operator = '$id_operator'");

    if ($update) {
        echo "<script>
                alert('Data operator berhasil diperbarui');
                window.location.href = 'daftar.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui data');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Operator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fdf0f5;
            font-family: 'Segoe UI', sans-serif;
        }
        .card-custom {
            background-color: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
            padding: 30px;
            margin-top: 50px;
        }
        .btn-pink {
            background-color: #ff4b7d;
            color: white;
            border-radius: 10px;
        }
        .btn-pink:hover {
            background-color: #e8436f;
        }
        .form-control {
            border-radius: 10px;
        }
        .header-pink {
            font-size: 22px;
            font-weight: bold;
            color: #ff4b7d;
            margin-bottom: 25px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-custom">
                <div class="header-pink">Edit Operator</div>
                <form method="POST">
                    <input type="hidden" name="id_operator" value="<?= $data['id_operator']; ?>">
                    <div class="mb-3">
                        <label for="nama_operator" class="form-label fw-semibold">Nama Operator</label>
                        <input type="text" class="form-control" id="nama_operator" name="nama_operator" value="<?= htmlspecialchars($data['nama_operator']); ?>" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-pink py-2 fs-5">Simpan Perubahan</button>
                    </div>
                </form>
            <div class="container">
                <!-- Tombol kembali -->
                <div class="d-flex justify-content-end mt-4">
                <a href="daftar.php" class="btn btn-pink px-4">Kembali</a>
            </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
