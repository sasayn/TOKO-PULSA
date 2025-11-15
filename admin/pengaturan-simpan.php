<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan amankan data dari form
    $nama_toko   = mysqli_real_escape_string($koneksi, $_POST['nama_toko']);
    $email_admin = mysqli_real_escape_string($koneksi, $_POST['email_admin']);
    $no_hp       = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat      = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // Cek apakah data pengaturan sudah ada
    $queryCek = mysqli_query($koneksi, "SELECT * FROM pengaturan LIMIT 1");

    if (mysqli_num_rows($queryCek) > 0) {
        // Jika sudah ada, lakukan update
        $query = mysqli_query($koneksi, "UPDATE pengaturan SET 
            nama_toko = '$nama_toko', 
            email_admin = '$email_admin', 
            no_hp = '$no_hp', 
            alamat = '$alamat'
        ");
    } else {
        // Jika belum ada, insert baru
        $query = mysqli_query($koneksi, "INSERT INTO pengaturan (nama_toko, email_admin, no_hp, alamat) 
            VALUES ('$nama_toko', '$email_admin', '$no_hp', '$alamat')");
    }

    // Redirect atau tampilkan pesan
    if ($query) {
        echo "<script>
                alert('Pengaturan berhasil disimpan.');
                window.location.href = 'pengaturan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan pengaturan!');
                window.location.href = 'pengaturan.php';
              </script>";
    }
} else {
    // Jika bukan metode POST
    echo "<script>
            alert('Akses tidak sah!');
            window.location.href = 'pengaturan.php';
          </script>";
}
?>
