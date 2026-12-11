<?php
// Ubah nilai $ball untuk mencoba warna yang berbeda.
$ball = 'purple';

$redbox = '';
$yellowbox = '';
$bluebox = '';
$greenbox = '';
$purplebox = '';
$colorlessbox = '';

if ($ball == 'red') {
    $redbox = $ball;
} elseif ($ball == 'yellow') {
    $yellowbox = $ball;
} elseif ($ball == 'blue') {
    $bluebox = $ball;
} elseif ($ball == 'green') {
    $greenbox = $ball;
} elseif ($ball == 'purple') {
    $purplebox = $ball;
} else {
    $colorlessbox = $ball;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 1 - If Elseif Else</title>
</head>
<body>
    <h1>Latihan 1: Struktur If, Elseif, Else</h1>
    <p>Warna bola: <strong><?= htmlspecialchars($ball) ?></strong></p>
    <p>Red box: <?= htmlspecialchars($redbox) ?></p>
    <p>Yellow box: <?= htmlspecialchars($yellowbox) ?></p>
    <p>Blue box: <?= htmlspecialchars($bluebox) ?></p>
    <p>Green box: <?= htmlspecialchars($greenbox) ?></p>
    <p>Purple box: <?= htmlspecialchars($purplebox) ?></p>
    <p>Colorless box: <?= htmlspecialchars($colorlessbox) ?></p>
    <p><a href="index.php">Kembali ke menu</a></p>
</body>
</html>
