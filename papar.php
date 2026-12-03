<?php
session_start();
?>

<h2>Biodata Pelajar </h2>
Nama: <?php echo $_SESSION["nama"];?><br>
Umur: <?php echo $_SESSION["umur"];?><br>
Kelas: <?php echo $_SESSION["kelas"];?><br>
Kursus: <?php echo $_SESSION["kursus"]; ?><br>