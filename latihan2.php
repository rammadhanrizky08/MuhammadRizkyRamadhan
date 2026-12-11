<?php
$hasil = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['total_beli'])) {
    $input = trim($_GET['total_beli']);

    if ($input === '' || !is_numeric($input) || (float)$input < 0) {
        $error = 'Masukkan jumlah pembelian berupa angka nol atau lebih.';
    } else {
        $total_beli = (float)$input;

        if ($total_beli >= 200000) {
            $persentase_diskon = 0.10;
        } elseif ($total_beli >= 100000) {
            $persentase_diskon = 0.05;
        } else {
            $persentase_diskon = 0.01;
        }

        $diskon = $persentase_diskon * $total_beli;
        $pembayaran = $total_beli - $diskon;

        $hasil = [
            'total' => $total_beli,
            'persentase' => $persentase_diskon * 100,
            'diskon' => $diskon,
            'pembayaran' => $pembayaran
        ];
    }
}

function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2 - Menghitung Diskon</title>
</head>
<body>
    <h1>Latihan 2: Menghitung Diskon Pembelian</h1>
    <form method="get">
        <label for="total_beli">Besar Pembelian (Rp):</label><br>
        <input type="number" id="total_beli" name="total_beli" min="0" step="1"
               value="<?= isset($_GET['total_beli']) ? htmlspecialchars($_GET['total_beli']) : '' ?>" required>
        <button type="submit">Tentukan Diskon</button>
    </form>

    <?php if ($error !== ''): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($hasil !== null): ?>
        <h2>Hasil Perhitungan</h2>
        <p>Total pembelian: <?= rupiah($hasil['total']) ?></p>
        <p>Diskon: <?= $hasil['persentase'] ?>% (<?= rupiah($hasil['diskon']) ?>)</p>
        <p><strong>Total pembayaran: <?= rupiah($hasil['pembayaran']) ?></strong></p>
    <?php endif; ?>

    <p><a href="index.php">Kembali ke menu</a></p>
</body>
</html>
