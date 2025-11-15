<?php

session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
          alert('Login Terlebih Dahulu');
          document.location.href = 'login.php';
          </script>";
    exit;
}

include '../config/koneksi.php';

// Total transaksi
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_transaksi");
$total_transaksi = mysqli_fetch_assoc($total_query)['total'];

// Total pendapatan
$pendapatan_query = mysqli_query($koneksi, "SELECT SUM(paket_pulsa) as total FROM tbl_transaksi");
$total_pendapatan = mysqli_fetch_assoc($pendapatan_query)['total'];

// Operator terbanyak
$operator_query = mysqli_query($koneksi, "SELECT nama_operator, COUNT(*) as jumlah FROM tbl_transaksi GROUP BY nama_operator ORDER BY jumlah DESC LIMIT 1");
$top_operator = mysqli_fetch_assoc($operator_query);

// Ambil data transaksi
$queryTransaksi = mysqli_query($koneksi, "SELECT * FROM tbl_transaksi ORDER BY tgl_transaksi DESC");

// Ambil data operator
$queryOperator = mysqli_query($koneksi, "SELECT * FROM operator");

// Ambil data paket pulsa
$queryPaket = mysqli_query($koneksi, "SELECT * FROM paket");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Admin</title>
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
        .dataTables_filter {
        float: right !important;
        }
        .dataTables_length {
        float: left !important;
        }
        .dataTables_paginate {
        display: flex;
        flex-direction: row-reverse; 
        gap: 4px; 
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
    <div class="main-content">
        <h2 class=" text-center text-pink mb-4"><i class="fas fa-home me-2"></i>Beranda Admin</h2>

            <div class="row mb-4">
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <h5 class="text-muted">Total Transaksi</h5>
                    <h2 class="text-pink"><?= $total_transaksi ?></h2>
                    <i class="bi bi-bar-chart-line-fill fs-1 text-pink"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <h5 class="text-muted">Total Pendapatan</h5>
                    <h2 class="text-pink">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h2>
                    <i class="bi bi-cash-stack fs-1 text-pink"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <h5 class="text-muted">Operator Terlaris</h5>
                    <h2 class="text-pink"><?= $top_operator['nama_operator'] ?? 'Belum Ada' ?></h2>
                    <i class="bi bi-trophy-fill fs-1 text-pink"></i>
                </div>
            </div>
        </div>


        <!-- Tabel Transaksi -->
        <div class="card shadow-sm mt-4">
    <div class="card-header bg-light">
        <h5 class="text-pink mb-0">Tabel Data Transaksi</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelTransaksi" class="table table-bordered table-hover align-middle">
                <thead class="table-light">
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
                    if (mysqli_num_rows($queryTransaksi) > 0) {
                        while ($data = mysqli_fetch_assoc($queryTransaksi)) {
                            echo "<tr>
                                <td>".$no++."</td>
                                <td>".$data['nama_pembeli']."</td>
                                <td>".$data['email']."</td>
                                <td>".$data['no_hp']."</td>
                                <td>".$data['nama_operator']."</td>
                                <td>Rp " . number_format((float)($data['paket_pulsa'] ?? 0), 0, ',', '.') . "</td>   
                                <td>".$data['tgl_transaksi']."</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-danger text-center'>Tidak ada transaksi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Aktifkan DataTables -->
<script>
$(document).ready(function() {
    $('#tabelTransaksi').DataTable({
        "pageLength": 5,
        "lengthMenu": [5, 10, 25, 50, 100],
        "language": {
            "search": "Search:",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "infoEmpty": "No data available",
            "zeroRecords": "No matching records found",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Previous"
            }
        }
    });
});
</script>

        <!-- Footer -->
        <footer class="text-center">
            &copy; 2025 Toko Pulsa Elsayn. All rights reserved.
        </footer>
    </div>
</div>
</body>
</html>
