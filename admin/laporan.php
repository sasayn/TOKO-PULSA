<?php include '../config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            background-color: #ffeff6;
            font-family: 'Segoe UI', sans-serif;
        }

        .wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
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
            padding: 25px;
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

        .table thead {
            background-color: #e83e8c;
            color: white;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #fdf0f6;
        }

        .table td, .table th {
            vertical-align: middle;
            text-align: center;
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
        <h2 class="text-center text-pink mb-4"><i class="fas fa-file-alt me-2"></i>Laporan Transaksi Penjualan</h2>

        <!-- Form Filter -->
        <div class="card-custom mb-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="<?= $_GET['dari'] ?? '' ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="<?= $_GET['sampai'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-pink"><i class="bi bi-search"></i> Tampilkan</button>
                    <a href="excel.php" class="btn btn-success"><i class="bi bi-file-earmark-excel-fill"></i> Export</a>
                </div>
            </form>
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

                        if (isset($_GET['dari']) && isset($_GET['sampai'])) {
                            $dari = $_GET['dari'];
                            $sampai = $_GET['sampai'];
                            $sql = "SELECT * FROM tbl_transaksi WHERE DATE(tgl_transaksi) BETWEEN '$dari' AND '$sampai' ORDER BY tgl_transaksi DESC";
                        } else {
                            $sql = "SELECT * FROM tbl_transaksi ORDER BY tgl_transaksi DESC";
                        }

                        $query = mysqli_query($koneksi, $sql);

                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                echo "<tr>
                                    <td>{$no}</td>
                                    <td>{$row['nama_pembeli']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['no_hp']}</td>
                                    <td>{$row['nama_operator']}</td>
                                    <td>Rp " . number_format((float)($row['paket_pulsa'] ?? 0), 0, ',', '.') . "</td>
                                    <td>{$row['tgl_transaksi']}</td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='7'>Tidak ada data ditemukan.</td></tr>";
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
        <footer class="text-center mt-5">
            &copy; 2025 Toko Pulsa Elsayn. All rights reserved.
        </footer>
    </div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
