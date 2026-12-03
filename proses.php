<?php
session_start();
$_SESSION["nama"]=$_POST["nama"];
$_SESSION["umur"]=$_POST["umur"];
$_SESSION["kelas"]=$_POST["kelas"];
$_SESSION["kursus"] = $_POST["kursus"];

header("Location: paper.php");
?>
