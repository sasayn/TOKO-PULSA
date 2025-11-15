<?php
include '../config/koneksi.php';

if (!isset($_GET['id_paket'])) {
    echo "<script>
            alert('ID Paket tidak ditemukan!');
            window.location.href = 'beranda-admin.php';
          </script>";
    exit;
}

$id_paket = $_GET['id_paket'];
$query = mysqli_query($koneksi, "SELECT * FROM paket WHERE id_paket = '$id_paket'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>
            alert('Data paket tidak ditemukan!');
            window.location.href = 'daftar.php';
          </script>";
    exit;
}

if (isset($_POST['update'])) {
    $id_paket = $_POST['id_paket'];  // ambil dari hidden input
    $nominal  = $_POST['nominal'];
    $harga    = $_POST['harga'];

    $query = mysqli_query($koneksi, "UPDATE paket SET nominal='$nominal', harga='$harga' WHERE id_paket='$id_paket'");

    if ($query) {
        echo "<script>
                alert('Data paket berhasil diperbarui!');
                window.location.href = 'daftar.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui data paket!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Paket Pulsa</title>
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
                <h3 class="text-center mb-4 text-pink">Edit Paket Pulsa</h3>

                <form method="POST">
                    <!-- Hidden input untuk bawa ID Paket -->
                    <input type="hidden" name="id_paket" value="<?= htmlspecialchars($data['id_paket']); ?>">

                    <div class="mb-3">
                        <label for="nominal" class="form-label fw-semibold">Nominal</label>
                        <input type="text" class="form-control" id="nominal" name="nominal" value="<?= htmlspecialchars($data['nominal']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label fw-semibold">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="<?= htmlspecialchars($data['harga']); ?>" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="update" class="btn btn-pink fs-5">Simpan Perubahan</button>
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
