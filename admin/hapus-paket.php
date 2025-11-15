<?php
session_start();
include '../config/koneksi.php'; 

if (isset($_GET['id_paket'])) {
    $id_paket = $_GET['id_paket'];

    // Jalankan query DELETE
    $query = mysqli_query($koneksi, "DELETE FROM paket WHERE id_paket = $id_paket");

    if ($query ) {
        echo "<script>
                alert('Daftar paket berhasil dihapus!');
                window.location.href = 'daftar.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus daftar paket. ID mungkin tidak ditemukan.');
                window.location.href = 'daftar.php';
              </script>";
    }
} 
?>
