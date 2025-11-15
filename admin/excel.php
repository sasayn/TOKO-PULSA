<?php
include '../config/koneksi.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_transaksi.xls");

echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Nama Pembeli</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Operator</th>
        <th>Paket Pulsa</th>
        <th>Tanggal Transaksi</th>
      </tr>";

$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM tbl_transaksi ORDER BY tgl_transaksi DESC");

while ($row = mysqli_fetch_assoc($query)) {
    echo "<tr>
            <td>{$no}</td>
            <td>{$row['nama_pembeli']}</td>
            <td>{$row['email']}</td>
            <td>{$row['no_hp']}</td>
            <td>{$row['nama_operator']}</td>
            <td>Rp " . number_format($row['paket_pulsa'], 0, ',', '.') . "</td>
            <td>{$row['tgl_transaksi']}</td>
          </tr>";
    $no++;
}

echo "</table>";
?>
