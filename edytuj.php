<?php 
require 'config.php'; 
if(!isset($_SESSION['login'])) header("Location: login.php");

$id = $_GET['id'];
$post = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM posty WHERE id=$id"));
if($post['autor'] != $_SESSION['login']) die("To nie Twój post!");

if($_POST) {
    $tresc = $_POST['tresc'];
    mysqli_query($conn, "UPDATE posty SET tresc='$tresc' WHERE id=$id");
    header("Location: watek.php?id=".$post['watek_id']);
}

?>
<!DOCTYPE html>
<html><head><title>Edytuj</title><link rel="stylesheet" href="style.css"></head><body>
<h2>Edytuj wpis</h2>
<form method="post">
    <textarea name="tresc" rows="5" cols="50" required><?php echo $post['tresc']; ?></textarea><br>
    <button>Zapisz</button>
</form>
<a href="watek.php?id=<?php echo $post['watek_id']; ?>">Anuluj</a>
</body></html>