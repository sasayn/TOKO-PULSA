<?php
include '../config/koneksi.php';

// Ambil data operator
$queryOperator = mysqli_query($koneksi, "SELECT * FROM operator");
if (!$queryOperator) {
    die("Query operator gagal: " . mysqli_error($koneksi));
}

// Ambil data paket pulsa
$queryPaket = mysqli_query($koneksi, "SELECT * FROM paket");
if (!$queryPaket) {
    die("Query paket gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            background-color: #ffeff6;
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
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
            flex-grow: 1;
            overflow-y: auto;
            padding: 40px;
            height: 100vh;
            display: flex;
            flex-direction: column;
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
            color: #ff3399;
            font-weight: bold !important;
        }

        footer {
            margin-top: auto;
            padding-top: 20px;
            font-size: 0.9rem;
            color: #888;
        }
    </style>
</head>

<body>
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
        <h2 class="text-center text-pink mb-4"><i class="fas fa-list me-2 mb-3"></i>Daftar Operator & Paket</h2>

        <div class="container-fluid">
            <div class="row">
                <!-- Operator -->
                <div class="col-md-6 mb-4">
                    <div class="card-custom p-4">
                        <h4 class="text-center text-pink mb-4">Daftar Operator</h4>
                        <a href="tambah-operator.php" class="btn btn-pink mb-3">Tambah</a>
                        <table class="table table-bordered text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Operator</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include '../config/koneksi.php';
                                $queryOperator = mysqli_query($koneksi, "SELECT * FROM operator");
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($queryOperator)) {
                                    echo "<tr>
                                            <td>{$no}</td>
                                            <td>{$row['nama_operator']}</td>
                                            <td>
                                                <a href='edit-operator.php?id_operator={$row['id_operator']}' class='btn btn-warning btn-sm'>Edit</a>
                                                <a href='hapus-operator.php?id_operator={$row['id_operator']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus operator ini?\")'>Hapus</a>
                                            </td>
                                        </tr>";
                                    $no++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Paket -->
                <div class="col-md-6 mb-4">
                    <div class="card-custom p-4">
                        <h4 class="text-center text-pink mb-4">Daftar Paket Pulsa</h4>
                        <a href="tambah-paket.php" class="btn btn-pink mb-3">Tambah</a>
                        <table class="table table-bordered text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Harga</th>
                                    <th>Nominal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $queryPaket = mysqli_query($koneksi, "SELECT * FROM paket");
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($queryPaket)) {
                                    echo "<tr>
                                            <td>{$no}</td>
                                            <td>Rp. " . number_format($row['harga'], 0, ',', '.') . "</td>
                                            <td>{$row['nominal']}</td>
                                            <td>
                                                <a href='edit-paket.php?id_paket={$row['id_paket']}' class='btn btn-warning btn-sm'>Edit</a>
                                                <a href='hapus-paket.php?id_paket={$row['id_paket']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus paket ini?\")'>Hapus</a>
                                            </td>
                                        </tr>";
                                    $no++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="text-center">
            &copy; 2025 Toko Pulsa Elsayn. All rights reserved.
        </footer>
    </div>
</body>
</html>

