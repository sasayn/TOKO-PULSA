<?php include 'config/koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Pulsa Elsayn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ff758c, #ff7eb3, #fad0c4);
            font-family: 'Segoe UI', sans-serif;
            color: #333;
        }
        .header {
            text-align: center;
            margin: 30px 0;
            color: #fff;
        }
        .header img {
            width: 120px;
            margin-bottom: 10px;
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.3));
        }
        .header h1 {
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            background: #fff;
        }
        .btn-pink {
            background: linear-gradient(45deg, #ff4d6d, #ff6f91);
            color: white;
            font-weight: bold;
            border: none;
            transition: all 0.3s ease-in-out;
        }
        .btn-pink:hover {
            background: linear-gradient(45deg, #ff2a5b, #ff4d6d);
            transform: scale(1.05);
        }
        .alert {
            border-radius: 10px;
            font-size: 1rem;
        }
        iframe {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .card h4 {
            color: #ff4d6d;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Alert Status -->
<div class="container mt-3">
    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>✅ Berhasil!</strong> Transaksi berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>❌ Gagal!</strong> Terjadi kesalahan, coba lagi.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
</div>

<div class="container">
    <div class="header">
        <img src="assets/img/logo (2).png" alt="Logo Toko">
        <h1>Toko Pulsa Elsayn</h1>
        <p class="lead">Isi pulsa cepat & terpercaya 💖</p>
    </div>

    <!-- Form -->
    <div class="card p-4 mt-4">
        <h3 class="mb-3 text-center text-danger">Isi Pulsa Anda</h3>
        <form method="POST" action="proses.php">
            <div class="mb-3">
                <label class="form-label">Nama Pembeli</label>
                <input type="text" name="nama_pembeli" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxx" required>
            </div>

            <div class="mb-3">
            <label class="form-label">Operator</label>
            <select name="nama_operator" class="form-select" required>
            <option value="">Pilih Operator</option>
            <?php
            $q = mysqli_query($koneksi, "SELECT DISTINCT nama_operator FROM operator");
            while ($row = mysqli_fetch_assoc($q)) {
            echo "<option value='{$row['nama_operator']}'>{$row['nama_operator']}</option>";}?>
            </select>
            </div>

            <div class="mb-3">
            <label class="form-label">Paket Pulsa</label>
            <select name="paket_pulsa" class="form-select" required>
            <option value="">Pilih Paket</option>
            <?php
            $q = mysqli_query($koneksi, "SELECT harga FROM paket");
            while ($row = mysqli_fetch_assoc($q)) {
            $nominal = number_format($row['harga'], 0, ',', '.');
            echo "<option value='{$row['harga']}'>Rp{$nominal}</option>";}?>
            </select>
            </div>
            
            <button type="submit" name="submit" class="btn btn-pink w-100 py-2">Beli</button>
        </form>
    </div>

    <!-- Kontak & Lokasi -->
    <div class="row mt-4 mb-4">
        <div class="col-md-6">
            <div class="card p-4 text-center">
                <h4>Kontak Kami</h4>
                <p><i class="bi bi-facebook text-primary"></i> Facebook: <a href="https://facebook.com/tokopulsaElsayn" target="_blank">fb.com/tokopulsaElsayn</a></p>
                <p><i class="bi bi-instagram text-danger"></i> Instagram: <a href="https://instagram.com/tokopulsaElsayn" target="_blank">@tokopulsaElsayn</a></p>
                <p><i class="bi bi-whatsapp text-success"></i> WhatsApp: <a href="https://wa.me/6289677892345" target="_blank">0896-7789-2345</a><p>
            </div>
        </div>
        
   <!-- Lokasi Toko -->
    <div class="col-md-6 d-flex">
        <div class="card p-4 w-100 text-center">
            <h4 class="text-danger mb-3">Lokasi Toko</h4>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30301.213848986576!2d103.79702677431641!3d-2.8690735!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3a8d1ece810b95%3A0x60cca0b05540ecc1!2sKonter%202PJ%20Cell%20Sekayu!5e1!3m2!1sid!2sid!4v1753689771629!5m2!1sid!2sid"
                width="100%" height="200" style="border:0; border-radius:10px;" allowfullscreen loading="lazy"></iframe>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        let alert = document.querySelector('.alert');
        if (alert) {
            alert.classList.remove('show');
        }
    }, 3000);
</script>
</body>
</html>
