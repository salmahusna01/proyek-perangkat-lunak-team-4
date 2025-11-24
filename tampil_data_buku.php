<?php
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM buku");
?>
<table border="1">
  <tr>
    <th>ID</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Aksi</th>
  </tr>
  <?php while($b = mysqli_fetch_array($data)){ ?>
  <tr>
    <td><?= $b['id_buku']; ?></td>
    <td><?= $b['judul']; ?></td>
    <td><?= $b['penulis']; ?></td>
    <td><?= $b['penerbit']; ?></td>
    <td><?= $b['tahun_terbit']; ?></td>
    <td>
      <a href="edit_buku.php?id=<?= $b['id_buku']; ?>">Edit</a> |
      <a href="hapus_buku.php?id=<?= $b['id_buku']; ?>">Hapus</a>
    </td>
  </tr>
  <?php } ?>
</table>
