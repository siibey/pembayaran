<?php
include 'config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Data Pembayaran</h2>
    <a href="create.php" class="btn btn-primary mb-3">Tambah Transaksi</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>TRX</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Jumlah Bayar</th>
                <th>Untuk Pembayaran</th>
                <th>Tanggal Bayar</th>
                <th>Metode Bayar</th>
                <th>No Referensi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM payments ORDER BY trx DESC";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['trx'] . "</td>";
                    echo "<td>" . $row['tanggal'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>Rp " . number_format($row['jmlbayar'], 0, ',', '.') . "</td>";
                    echo "<td>" . htmlspecialchars($row['utkpembyrn']) . "</td>";
                    echo "<td>" . $row['tglbyr'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['metodbyr']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['noreff']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
                    echo "<td>
                            <a href='edit.php?id=" . $row['trx'] . "' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='delete.php?id=" . $row['trx'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                            <a href='print.php?id=" . $row['trx'] . "' class='btn btn-info btn-sm' target='_blank'>Cetak</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='10' class='text-center'>Tidak ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>