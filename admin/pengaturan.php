<?php
include '../config/koneksi.php';

// Ambil data pengaturan jika sudah ada
$result = mysqli_query($koneksi, "SELECT * FROM pengaturan LIMIT 1");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        html, body {
            height: 100%;
            overflow: hidden; 
            background-color: #ffeff6;
            font-family: 'Segoe UI', sans-serif; 
        }
        .wrapper {
            display: flex;
            height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #ff4da6, #ff3399);
            padding: 30px 20px;
            color: white;
        }
        .sidebar a {
            position: relative;
            color: white;
            text-decoration: none;
            display: block;
            margin: 15px 0;
            padding-left: 5px;
            transition: all 0.3s ease;
        }
        .sidebar a::before {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: white;
            transition: 0.3s ease;
        }
        .sidebar a:hover::before {
            width: 100%;
        }
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 30px 40px;
        }
        .card-custom {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            background-color: white;
        }
        .btn-pink {
            background-color: #ff4da6;
            color: white;
        }
        .btn-pink:hover {
            background-color: #e6399b;
        }
        .text-pink {
            color: #ff4da6;
            font-weight: bold !important;
        }
        footer {
            margin-top: 30px;
            font-size: 14px;
            color: #888;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4><i class="fas fa-user-circle me-2"></i>Elsayn</h4>
        <hr style="border-color: rgba(255,255,255,0.3);">
        <a href="beranda-admin.php"><i class="fas fa-home me-2"></i>Beranda Admin</a>
        <a href="laporan.php"><i class="fas fa-file-alt me-2"></i>Laporan Transaksi</a>
        <a href="daftar.php"><i class="fas fa-list me-2"></i>Daftar Operator & Paket</a>
        <a href="pengaturan.php"><i class="fas fa-user-cog me-2"></i>Pengaturan</a>
        <a href="../index.php"><i class="fas fa-house-damage me-2"></i>Halaman Utama</a>
    </div>


      <!-- Main Content -->
      <div class="col-md-9 p-5">
        <h3 class="text-center text-pink mb-4"><i class="fas fa-user-cog"></i> Pengaturan Toko Pulsa</h3>

        <div class="form-container">
          <form action="pengaturan-simpan.php" method="POST">
            <div class="mb-3">
              <label class="form-label"><i class="bi bi-shop"></i> Nama Toko</label>
              <input type="text" name="nama_toko" class="form-control" value="<?= $data['nama_toko'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="bi bi-envelope"></i> Email Admin</label>
              <input type="email" name="email_admin" class="form-control" value="<?= $data['email_admin'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="bi bi-phone-fill"></i> Nomor HP</label>
              <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?>" required>

            </div>
            <div class="mb-3">
              <label class="form-label"><i class="bi bi-geo-alt-fill"></i> Alamat</label>
              <textarea name="alamat" class="form-control" rows="3" required><?= $data['alamat'] ?? '' ?></textarea>
            </div>
            <button type="submit" class="btn btn-pink"><i class="bi bi-save"></i> Simpan Pengaturan</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
