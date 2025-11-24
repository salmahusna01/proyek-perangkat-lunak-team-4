<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$b = mysqli_fetch_array($data);
?>
<form method="POST">
  <input type="hidden" name="id_buku" value="<?= $b['id_buku']; ?>">
  Judul: <input type="text" name="judul" value="<?= $b['judul']; ?>"><br>
  Penulis: <input type="text" name="penulis" value="<?= $b['penulis']; ?>"><br>
  Penerbit: <input type="text" name="penerbit" value="<?= $b['penerbit']; ?>"><br>
  Tahun Terbit: <input type="text" name="tahun_terbit" value="<?= $b['tahun_terbit']; ?>"><br>
  <input type="submit" name="update" value="Update">
</form>

<?php
if(isset($_POST['update'])){
    $id = $_POST['id_buku'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun_terbit'];

    mysqli_query($koneksi, "UPDATE buku SET 
      judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun_terbit='$tahun' 
      WHERE id_buku='$id'");
    header("Location: tampil_buku.php");
}
?>
