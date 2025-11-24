<?php
include 'koneksi.php';
if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun_terbit'];

    $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit)
              VALUES ('$judul','$penulis','$penerbit','$tahun')";
    mysqli_query($koneksi, $query);
    header("Location: tampil_buku.php");
}
?>
<form method="POST">
  Judul: <input type="text" name="judul"><br>
  Penulis: <input type="text" name="penulis"><br>
  Penerbit: <input type="text" name="penerbit"><br>
  Tahun Terbit: <input type="text" name="tahun_terbit"><br>
  <input type="submit" name="simpan" value="Simpan">
</form>
