<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "forum_wedkarstwo");
if(!$conn) {
    die("Nie działa baza");
}
mysqli_set_charset($conn, "utf8");
?>