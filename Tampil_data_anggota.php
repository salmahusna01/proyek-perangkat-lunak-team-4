<?php include "koneksi.php"; ?>

<h2>Data Anggota</h2>
<a href="tambah.php">+ Tambah Anggota</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM anggota");
    while ($d = mysqli_fetch_assoc($data)) {
    ?>
        <tr>
            <td><?= $d['id']; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td><?= $d['no_hp']; ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id']; ?>">Edit</a> |
                <a href="hapus.php?id=<?= $d['id']; ?>">Hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>
