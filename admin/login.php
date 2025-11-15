<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $result = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");

    if ($result && mysqli_num_rows($result) == 1) {
        $data = mysqli_fetch_assoc($result);

        if (password_verify($password, $data['password'])) {
            $_SESSION['login']    = true;
            $_SESSION['id']       = $data['id'];
            $_SESSION['username'] = $data['username'];

            header("Location: beranda-admin.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
        crossorigin="anonymous">

    <style>
        body {
            background: linear-gradient(to right, #fce4ec, #f8bbd0);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 40px;
            background-color: white;
            animation: fadeIn 1s ease-in-out;
        }
        .btn-pink {
            background-color: #ff4da6;
            color: white;
        }
        .btn-pink:hover {
            background-color: #ff4da6;
        }
        .text-pink {
            color: #ff4da6;
            font-weight: bold !important;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-5 login-card shadow p-4 rounded-4 bg-white">
        
        <!-- LOGO -->
        <div class="text-center mb-3">
            <img src="../assets/img/logo (2).png" alt="Logo Toko Pulsa" width="80" class="mb-2 rounded-circle shadow-sm">
        </div>

        <!-- JUDUL -->
        <h3 class="text-center mb-4 text-pink">Login Admin</h3>

        <?php if (isset($error)) : ?>
        <div class="alert alert-danger text-center">
        Username/Password Salah
        </div>
        <?php endif; ?>


        <!-- FORM -->
        <form action="login.php" method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <button type="submit" name="login" class="btn btn-pink w-100">Login</button>
            <p class="mt-5 mb-3 text-muted text-center">Copyright &copy; Elsayn <?= date('Y') ?></p>
        </form>
    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-ltrjvnR4/J54Jw2K5j1EuvnMgLzWcYJZ3z59dBEMT3vH6XsFrFJp46Bs88K1g53j" 
        crossorigin="anonymous"></script>
</body>
</html>