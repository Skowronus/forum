<?php
require 'config.php';
if(!isset($_SESSION['login'])) header("Location: login.php");

$id = $_GET['id'];
$watek = $_GET['watek'];
$post = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM posty WHERE id=$id"));
if($post['autor'] != $_SESSION['login']) die("Nie możesz usunąć!");

mysqli_query($conn, "DELETE FROM posty WHERE id=$id");
header("Location: watek.php?id=$watek");