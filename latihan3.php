<?php
$destination = 'Tokyo'; // Coba ganti: Las Vegas, Amsterdam, Egypt, atau Caribbean Islands.

switch ($destination) {
    case 'Las Vegas':
        $pesan = 'Bring an extra $500';
        break;

    case 'Amsterdam':
        $pesan = 'Bring an open mind';
        break;

    case 'Egypt':
        $pesan = 'Bring 15 bottles of SPF 50 Sunscreen';
        break;

    case 'Tokyo':
        $pesan = 'Bring lots of money';
        break;

    case 'Caribbean Islands':
        $pesan = 'Bring a swimsuit';
        break;

    default:
        $pesan = 'Tidak ada rekomendasi khusus untuk tujuan tersebut.';
        break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 3 - Switch Case</title>
</head>
<body>
    <h1>Latihan 3: Switch Case</h1>
    <p>Tujuan wisata: <strong><?= htmlspecialchars($destination) ?></strong></p>
    <p>Rekomendasi: <?= htmlspecialchars($pesan) ?></p>
    <p><a href="index.php">Kembali ke menu</a></p>
</body>
</html>
