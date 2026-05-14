<?php
include 'config.php';

$id = $_GET['id'] ?? 0;

// Ambil data
$stmt = $conn->prepare("SELECT * FROM payments WHERE trx = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $nama = $_POST['nama'];
    $jmlbayar = $_POST['jmlbayar'];
    $utkpembyrn = $_POST['utkpembyrn'];
    $tglbyr = $_POST['tglbyr'];
    $metodbyr = $_POST['metodbyr'];
    $noreff = $_POST['noreff'];
    $keterangan = $_POST['keterangan'];

    $stmt = $conn->prepare("UPDATE payments SET tanggal=?, nama=?, jmlbayar=?, utkpembyrn=?, tglbyr=?, metodbyr=?, noreff=?, keterangan=? WHERE trx=?");
    $stmt->bind_param("ssdsssssi", $tanggal, $nama, $jmlbayar, $utkpembyrn, $tglbyr, $metodbyr, $noreff, $keterangan, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Transaksi #<?= $data['trx'] ?></h2>
    <form method="POST">
        <div class="mb-3">
            <label>Tanggal Transaksi</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Jumlah Bayar (Rp)</label>
            <input type="number" step="0.01" name="jmlbayar" class="form-control" value="<?= $data['jmlbayar'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Untuk Pembayaran</label>
            <textarea name="utkpembyrn" class="form-control" rows="2"><?= htmlspecialchars($data['utkpembyrn']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Tanggal Bayar</label>
            <input type="date" name="tglbyr" class="form-control" value="<?= $data['tglbyr'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Metode Bayar</label>
            <select name="metodbyr" class="form-select" required>
                <option value="Tunai" <?= $data['metodbyr'] == 'Tunai' ? 'selected' : '' ?>>Tunai</option>
                <option value="Transfer Bank" <?= $data['metodbyr'] == 'Transfer Bank' ? 'selected' : '' ?>>Transfer Bank</option>
                <option value="Kartu Kredit" <?= $data['metodbyr'] == 'Kartu Kredit' ? 'selected' : '' ?>>Kartu Kredit</option>
                <option value="E-Wallet" <?= $data['metodbyr'] == 'E-Wallet' ? 'selected' : '' ?>>E-Wallet</option>
            </select>
        </div>
        <div class="mb-3">
            <label>No Referensi</label>
            <input type="text" name="noreff" class="form-control" value="<?= htmlspecialchars($data['noreff']) ?>">
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2"><?= htmlspecialchars($data['keterangan']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>