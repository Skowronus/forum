<?php 
require 'config.php'; 
if(!isset($_SESSION['login'])) header("Location: login.php");

if($_POST) {
    $tytul = $_POST['tytul'];
    $autor = $_SESSION['login'];
    mysqli_query($conn, "INSERT INTO watki (tytul, autor, data) VALUES ('$tytul', '$autor', NOW())");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html><head><title>Nowy wątek</title><link rel="stylesheet" href="style.css"></head><body>
<h2>Nowy wątek</h2>
<form method="post">
    Tytuł: <input type="text" name="tytul" size="50" required><br><br>
    <button>Utwórz</button>
</form>
<a href="index.php">Anuluj</a>
</body></html>