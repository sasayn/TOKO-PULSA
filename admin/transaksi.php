<?php
include '../config/koneksi.php';

// Ambil semua data transaksi dari tabel tbl_transaksi
$query = mysqli_query($koneksi, "SELECT * FROM tbl_transaksi ORDER BY tgl_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            max-width: 1000px;
        }
        .card-custom {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        h2 {
            color: #ff4d6d;
            font-weight: bold;
        }
        .table thead {
            background: #ff4d6d;
            color: #fff;
        }
        .btn-secondary {
            background-color: #e84362;
            border: none;
        }
        .btn-secondary:hover {
            background-color: #d73753;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="card-custom">
        <h2 class="mb-4 text-center">📋 Daftar Transaksi</h2>

        <!-- Tombol kembali -->
        <div class="mb-3">
            <a href="dashboard.php" class="btn btn-secondary">⬅ Kembali</a>
        </div>

        <table class="table table-striped table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pembeli</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Operator</th>
                    <th>Paket Pulsa</th>
                    <th>Tanggal Transaksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($query) > 0) {
                    while ($data = mysqli_fetch_assoc($query)) {
                        echo "<tr>
                                <td>".$no++."</td>
                                <td>".$data['nama_pembeli']."</td>
                                <td>".$data['email']."</td>
                                <td>".$data['no_hp']."</td>
                                <td>".$data['nama_operator']."</td>
                                <td>Rp ".number_format($data['paket_pulsa'], 0, ',', '.')."</td>
                                <td>".$data['tgl_transaksi']."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr>
                            <td colspan='7' class='text-center text-danger'>Tidak ada transaksi.</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
