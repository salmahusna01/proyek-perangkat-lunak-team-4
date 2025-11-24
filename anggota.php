<?php
include "koneksi.php";
?>

<h2>Data Anggota</h2>
<a href="Tambah_data_anggota.php">+ Tambah Anggota</a>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>nama</th>
        <th>username</th>
        <th>password</th>
        <th>email</th>
    </tr>

    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM anggota");

    while($data = mysqli_fetch_assoc($query)){
    ?>
        <tr>
            <td><?= $data['id_anggota']; ?></td>
            <td><?= $data['nama_anggota']; ?></td>
            <td><?= $data['username']; ?></td>
            <td><?= $data['email']; ?></td>
            <td>
                <a href="edit_data_anggota.php?id=<?= $data['id_anggota']; ?>">edit</a> |
                <a href="hapus_data_anggota.php?id=<?= $data['id_anggota']; ?>">hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>
