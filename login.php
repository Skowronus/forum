<?php require 'config.php'; ?>
<!DOCTYPE html>
<html><head><title>Logowanie</title><link rel="stylesheet" href="style.css"></head><body>
<h2>Logowanie</h2>
<?php
if($_POST) {
    $login = $_POST['login'];
    $haslo = md5($_POST['haslo']);
    $wyn = mysqli_query($conn, "SELECT * FROM uzytkownicy WHERE login='$login' AND haslo='$haslo'");
    if(mysqli_num_rows($wyn) > 0) {
        $u = mysqli_fetch_array($wyn);
        $_SESSION['login'] = $u['login'];
        $_SESSION['id'] = $u['id'];
        header("Location: index.php");
    } else {
        echo "<p style='color:red'>Zły login lub hasło!</p>";
    }
}
?>
<form method="post">
    Login: <input type="text" name="login" required><br><br>
    Hasło: <input type="password" name="haslo" required><br><br>
    <button>Zaloguj</button>
</form>
<a href="index.php">Powrót</a>
</body></html>