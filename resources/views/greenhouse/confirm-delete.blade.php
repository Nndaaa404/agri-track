<?php
include 'koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM greenhouse WHERE id='$id'");
header("Location: index.php");
?>
