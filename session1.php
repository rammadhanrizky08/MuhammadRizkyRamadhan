
<?php
session_start();

if (isset($_POST['Login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Pemeriksaan username dan password
    if ($user == "rahadian" && $pass == "123") {
        $_SESSION['login'] = $user;

        echo "<h1>Anda berhasil LOGIN</h1>";
        echo "<h2><a href='session2.php'>Masuk ke Halaman Session</a></h2>";
    } else {
        echo "<h3>Username atau Password salah!</h3>";
    }
} else {
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Session PHP</title>
</head>
<body>
    <h2>Login Here...</h2>

    <form method="post" action="">
        Username:
        <input type="text" name="user" required>
        <br><br>

        Password:
        <input type="password" name="pass" required>
        <br><br>

        <input type="submit" name="Login" value="Log In">
    </form>
</body>
</html>

<?php
}
?>
