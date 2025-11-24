<?php
include "koneksi.php";
?>

<h2>Data Buku</h2>
<a href="tambah_data_buku.php">+ tambah buku</a>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>judul</th>
        <th>penulis</th>
        <th>penerbit</th>
        <th>stok</th>
    </tr>

    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM buku");

    while($data = mysqli_fetch_assoc($query)){
    ?>
        <tr>
            <td><?= $data['id_buku']; ?></td>
            <td><?= $data['judul_buku']; ?></td>
            <td><?= $data['penulis']; ?></td>
            <td><?= $data['penerbit']; ?></td>
            <td><?= $data['stok']; ?></td>
            <td>
                <a href="edit_data_buku.php?id=<?= $data['id_buku']; ?>">edit</a> |
                <a href="hapus_data_buku.php?id=<?= $data['id_buku']; ?>">hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>
