<?php 
session_start();
include '../config/koneksi.php';

// Cek apakah parameter id_operator tersedia
if (isset($_GET['id_operator'])) {
    $id = (int)$_GET['id_operator'];

    // Jalankan query DELETE
    $query = mysqli_query($koneksi, "DELETE FROM operator WHERE id_operator = $id");


    if ($query && mysqli_affected_rows($koneksi) > 0) {
        echo "<script>
                alert('Daftar Operator Berhasil Dihapus');
                document.location.href = 'daftar.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus operator. Mungkin ID tidak ditemukan.');
                document.location.href = 'daftar.php';
              </script>";
    }
} 
?>
