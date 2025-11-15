<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; 
include 'config/koneksi.php';
session_start();

// Tambah Operator
function tambahOperator($nama_operator) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, "INSERT INTO operator (nama_operator) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $nama_operator);
    return mysqli_stmt_execute($stmt);
}

// Edit Operator
function editOperator($id_operator, $nama_operator) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, "UPDATE operator SET nama_operator=? WHERE id_operator=?");
    mysqli_stmt_bind_param($stmt, "si", $nama_operator, $id_operator);
    return mysqli_stmt_execute($stmt);
}

// Hapus Operator
function hapusOperator($id_operator) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, "DELETE FROM operator WHERE id_operator=?");
    mysqli_stmt_bind_param($stmt, "i", $id_operator);
    return mysqli_stmt_execute($stmt);
}

// Tambah Paket
function tambahPaket($nama_operator, $nominal, $harga) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, "INSERT INTO paket_pulsa (nama_operator, nominal, harga) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sii", $nama_operator, $nominal, $harga);
    return mysqli_stmt_execute($stmt);
}

// Edit Paket
function editPaket($id_paket, $nama_operator, $nominal, $harga) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, "UPDATE paket_pulsa SET nama_operator=?, nominal=?, harga=? WHERE id_paket=?");
    mysqli_stmt_bind_param($stmt, "siii", $nama_operator, $nominal, $harga, $id_paket);
    return mysqli_stmt_execute($stmt);
}

// Hapus Paket
function hapusPaket($id_paket) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, "DELETE FROM paket WHERE id_paket=?");
    mysqli_stmt_bind_param($stmt, "i", $id_paket);
    return mysqli_stmt_execute($stmt);
}

// Ambil data dari form
$nama     = htmlspecialchars($_POST['nama_pembeli']);
$email    = htmlspecialchars($_POST['email']);
$no_hp    = htmlspecialchars($_POST['no_hp']);
$operator = htmlspecialchars($_POST['nama_operator']);
$paket    = htmlspecialchars($_POST['paket_pulsa']);

// Simpan ke session untuk halaman konfirmasi
$_SESSION['pembelian'] = [
    'nama'     => $nama,
    'email'    => $email,
    'no_hp'    => $no_hp,
    'operator' => $operator,
    'paket'    => $paket,
];

// Simpan ke database
$stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_transaksi (nama_pembeli, email, no_hp, nama_operator, paket_pulsa) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $nama, $email, $no_hp, $operator, $paket);
mysqli_stmt_execute($stmt);

// Kirim email ke pembeli
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'saaayeee18@gmail.com'; // email pengirim
    $mail->Password   = 'quyj zgyt srmp bjbe'; // app password Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('saaayeee18@gmail.com', 'Toko Pulsa');
    $mail->addAddress($email, $nama);

    $mail->isHTML(true);
    $mail->Subject = 'Konfirmasi Pemesanan Pulsa';
    $mail->Body    = "
        Halo <b>$nama</b>,<br>Terima kasih sudah membeli pulsa ditoko kami^.^.<br><br>Pembelian akan segera kami proses.<br>
        <b>Nomor HP:</b> $no_hp <br>
        <b>Operator:</b> $operator <br>
        <b>Paket Pulsa:</b> Rp" . number_format($paket, 0, ',', '.') . "<br><br>
        Salam,<br>
        Toko Pulsa
    ";

    $mail->send();
} catch (Exception $e) {
    // Kalau gagal kirim email, tetap redirect tapi bisa tambahkan log error
    error_log("Email gagal: {$mail->ErrorInfo}");
}

// Setelah kirim email, redirect ke konfirmasi
if (mysqli_stmt_affected_rows($stmt) > 0) {
    header("Location: konfirmasi.php?status=success");
} else {
    header("Location: konfirmasi.php?status=error");
}
exit;
?>
