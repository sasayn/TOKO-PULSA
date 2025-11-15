<?php include '../config/koneksi.php'; ?>

<div class="card-custom mb-4">
    <h2 class="text-center">Daftar Operator</h2>
    <a href="operator.php" class="btn btn-success mb-2">Tambah Operator</a>
    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr><th>No</th><th>Nama Operator</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $result = mysqli_query($koneksi, "SELECT * FROM operator");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>$no</td>
                        <td>{$row['nama_operator']}</td>
                        <td>
                            <a href='edit-operator.php?id={$row['id_operator']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='operator.php?id={$row['id_operator']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin?\")'>Hapus</a>
                        </td>
                      </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</div>

<div class="card-custom">
    <h2 class="text-center"> Daftar Paket Pulsa</h2>
    <a href="operator.php" class="btn btn-success mb-2">Tambah Paket</a>
    <table class="table table-bordered text-center">
        <thead class="table-danger">
            <tr><th>No</th><th>Nama Operator</th><th>Nominal</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $result = mysqli_query($koneksi, "SELECT * FROM paket");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>$no</td>
                        <td>{$row['id_operator']}</td>
                        <td>Rp ".number_format($row['nominal'], 0, ',', '.')."</td>
                        <td>
                            <a href='paket.php?id={$row['id_paket']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='paket.php?id={$row['id_paket']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin?\")'>Hapus</a>
                        </td>
                      </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</div>



