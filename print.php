<?php
include 'config.php';

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM payments WHERE trx = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    die("Transaksi tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Transaksi #<?= $data['trx'] ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .print-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .detail-row {
            margin-bottom: 10px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
        .value {
            display: inline-block;
        }
        hr {
            margin: 20px 0;
        }
        .btn-print {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body>
<div class="print-container">
    <div class="header">
        <h2>Bukti Pembayaran</h2>
        <p>No. Transaksi: <?= $data['trx'] ?></p>
    </div>
    <hr>
    <div class="detail-row">
        <span class="label">Tanggal Transaksi:</span>
        <span class="value"><?= $data['tanggal'] ?></span>
    </div>
    <div class="detail-row">
        <span class="label">Nama:</span>
        <span class="value"><?= htmlspecialchars($data['nama']) ?></span>
    </div>
    <div class="detail-row">
        <span class="label">Jumlah Bayar:</span>
        <span class="value">Rp <?= number_format($data['jmlbayar'], 0, ',', '.') ?></span>
    </div>
    <div class="detail-row">
        <span class="label">Untuk Pembayaran:</span>
        <span class="value"><?= nl2br(htmlspecialchars($data['utkpembyrn'])) ?></span>
    </div>
    <div class="detail-row">
        <span class="label">Tanggal Bayar:</span>
        <span class="value"><?= $data['tglbyr'] ?></span>
    </div>
    <div class="detail-row">
        <span class="label">Metode Bayar:</span>
        <span class="value"><?= htmlspecialchars($data['metodbyr']) ?></span>
    </div>
    <div class="detail-row">
        <span class="label">No Referensi:</span>
        <span class="value"><?= htmlspecialchars($data['noreff']) ?></span>
    </div>
    <div class="detail-row">
        <span class="label">Keterangan:</span>
        <span class="value"><?= nl2br(htmlspecialchars($data['keterangan'])) ?></span>
    </div>
    <div class="btn-print">
        <button onclick="window.print()" class="btn btn-primary">Cetak / Print</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>
</div>
</body>
</html>