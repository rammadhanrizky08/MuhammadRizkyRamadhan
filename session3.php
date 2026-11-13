
<?php
session_start();

if (isset($_SESSION['login'])) {

    unset($_SESSION);
    session_destroy();

    echo "<h1>Anda sudah berhasil LOGOUT</h1>";
    echo "<h2><a href='session1.php'>Login kembali</a></h2>";
    echo "<h2>Anda sekarang tidak bisa masuk ke halaman 
    <a href='session2.php'>session2.php</a> lagi</h2>";

} else {
    echo "Anda belum login.";
}
?>
