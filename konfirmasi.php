<?php
session_start();
$data = $_SESSION['pembelian'] ?? null;

if (!$data) {
    echo "Tidak ada data pembelian.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
        <style>
        body {
            background-color: #fef1f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            animation: fadeInBody 1s ease-in-out;
        }

        .card-custom {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(255, 192, 203, 0.3);
            background-color: #ffffff;
            padding: 30px;
            animation: slideUp 1s ease;
        }

        .text-pink {
            color: #e91e63;
        }
        .btn-pink {
            background-color: #e91e63;
            color: #fff;
            border: none;
        }
        .btn-pink:hover {
            background-color: #d81b60;
        }
        .icon-circle {
            background: #ffe4ec;
            border-radius: 50%;
            padding: 12px;
            display: inline-block;
            margin-bottom: 15px;
        }

        @keyframes fadeInBody {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .info-item {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInItem 0.8s forwards;
        }

        .info-item:nth-child(1) { animation-delay: 0.2s; }
        .info-item:nth-child(2) { animation-delay: 0.4s; }
        .info-item:nth-child(3) { animation-delay: 0.6s; }
        .info-item:nth-child(4) { animation-delay: 0.8s; }
        .info-item:nth-child(5) { animation-delay: 1s; }

        @keyframes fadeInItem {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

</head>
<body class="d-flex align-items-center justify-content-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card card-custom p-5 text-center">
                    <div class="icon-circle">
                        <i class="fas fa-check-circle fa-3x text-pink"></i>
                    </div>
                    <h2 class="text-pink mb-3">Pembelian Berhasil!</h2>
                    <p class="mb-2">Terima kasih, <strong><?= htmlspecialchars($data['nama']) ?></strong>. Pesananmu sedang diproses.</p>
                    <hr>
                    <div class="text-start mt-4">
                        <p><i class="fas fa-envelope me-2 text-pink"></i><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
                        <p><i class="fas fa-phone me-2 text-pink"></i><strong>No HP:</strong> <?= htmlspecialchars($data['no_hp']) ?></p>
                        <p><i class="fas fa-signal me-2 text-pink"></i><strong>Operator:</strong> <?= htmlspecialchars($data['operator']) ?></p>
                        <p><i class="fas fa-coins me-2 text-pink"></i><strong>Paket Pulsa:</strong> Rp<?= number_format($data['paket'], 0, ',', '.') ?></p>
                    </div>
                    <hr>
                    <a href="index.php" class="btn btn-pink px-4 mt-3">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
