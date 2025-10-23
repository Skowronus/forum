<?php 
require 'config.php'; 
$id = $_GET['id'] ?? 0;
$watek = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM watki WHERE id=$id"));
if(!$watek) die("Nie ma takiego wątku!");

if($_POST && isset($_SESSION['login'])) {
    $tresc = $_POST['tresc'];
    $autor = $_SESSION['login'];
    mysqli_query($conn, "INSERT INTO posty (watek_id, autor, tresc, data) VALUES ($id, '$autor', '$tresc', NOW())");
}
?>
<!DOCTYPE html>
<html><head><title><?php echo $watek['tytul']; ?></title><link rel="stylesheet" href="style.css"></head><body>

<h1><?php echo htmlspecialchars($watek['tytul']); ?></h1>
<p><small><?php echo $watek['autor']; ?> | <?php echo $watek['data']; ?></small></p>

<?php if(isset($_SESSION['login'])): ?>
<form method="post">
    <textarea name="tresc" rows="4" cols="50" placeholder="Twoja odpowiedź..." required></textarea><br>
    <button>Wyślij</button>
</form>
<?php endif; ?>

<hr>

<?php
$posty = mysqli_query($conn, "SELECT * FROM posty WHERE watek_id=$id ORDER BY data");
while($p = mysqli_fetch_array($posty)) {
    $moj = (isset($_SESSION['login']) && $_SESSION['login'] == $p['autor']);
    echo '<div class="post">
        <b>'.$p['autor'].'</b> <small>'.$p['data'].'</small>';
    if($moj) {
        echo ' <a href="edytuj.php?id='.$p['id'].'" style="color:blue">[edytuj]</a>';
        echo ' <a href="usun.php?id='.$p['id'].'&watek='.$id.'" style="color:red" onclick="return confirm(\'Na pewno?\')">[usuń]</a>';
    }
    echo '<p>'.nl2br(htmlspecialchars($p['tresc'])).'</p>
    </div><hr>';
}
?>
<a href="index.php">Powrót do listy</a>
</body></html>