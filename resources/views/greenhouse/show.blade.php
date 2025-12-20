<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM greenhouse");
?>
<h2>Data Greenhouse</h2>
<a href="create.php">Tambah Greenhouse</a>
<table border="1" cellpadding="8">
<tr>
    <th>ID</th><th>Nama</th><th>Lokasi</th><th>Suhu</th><th>Aksi</th>
</tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['location'] ?></td>
    <td><?= $row['area (m2)'] ?></td>
    <td><?= $row['temperature'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
