<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM greenhouse WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $loc  = $_POST['location'];
    $temp = $_POST['temperature'];

    mysqli_query($conn, "UPDATE greenhouse SET 
            name='$name',
            location='$loc',
            temperature='$temp'
        WHERE id='$id'");

    header("Location: index.php");
}
?>

<h2>Edit Greenhouse</h2>
<form method="POST">
Nama: <input type="text" name="name" value="<?= $row['name'] ?>"><br>
Lokasi: <input type="text" name="location" value="<?= $row['location'] ?>"><br>
Suhu: <input type="number" step="0.1" name="temperature" value="<?= $row['temperature'] ?>"><br><br>
<button type="submit" name="update">Update</button>
</form>
