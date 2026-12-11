<?php
$nama_hari = date('l');

switch ($nama_hari) {
    case 'Sunday':
        $hari = 'Minggu';
        $kegiatan = 'Waktu untuk istirahat';
        break;

    case 'Monday':
        $hari = 'Senin';
        $kegiatan = 'Meeting awal minggu jam 08.00';
        break;

    case 'Tuesday':
        $hari = 'Selasa';
        $kegiatan = 'Pembukaan Workshop Diklat';
        break;

    case 'Wednesday':
        $hari = 'Rabu';
        $kegiatan = 'Seminar Launching Window Vista di JHCC';
        break;

    case 'Thursday':
        $hari = 'Kamis';
        $kegiatan = 'Pertemuan dengan Mahasiswa';
        break;

    case 'Friday':
        $hari = 'Jumat';
        $kegiatan = 'Jogging bersama';
        break;

    default:
        $hari = 'Sabtu';
        $kegiatan = 'Survey harga ke Dusit, Mangga Dua';
        break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 4 - Nama Hari</title>
</head>
<body>
    <h1>Latihan 4: Switch Case Nama Hari</h1>
    <p>Hari ini: <strong><?= $hari ?></strong></p>
    <p>Kegiatan: <?= htmlspecialchars($kegiatan) ?></p>
    <p><a href="index.php">Kembali ke menu</a></p>
</body>
</html>
