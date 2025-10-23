<?php require 'config.php'; ?>
<!DOCTYPE html>
<html><head><title>Rejestracja</title><link rel="stylesheet" href="style.css"></head><body>
<h2>Rejestracja</h2>
<?php
if($_POST) {
    $login = $_POST['login'];
    $haslo = md5($_POST['haslo']);
    mysqli_query($conn, "INSERT INTO uzytkownicy (login, haslo) VALUES ('$login', '$haslo')");
    if(mysqli_error($conn)) {
        echo "<p style='color:red'>Login zajęty!</p>";
    } else {
        echo "<p>Zarejestrowano! <a href='login.php'>Zaloguj się</a></p>";
    }
}
?>
<form method="post">
    Login: <input type="text" name="login" required><br><br>
    Hasło: <input type="password" name="haslo" required><br><br>
    <button>Zarejestruj</button>
</form>
<a href="index.php">Powrót</a>
</body></html>