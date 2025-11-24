<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'");
?>

<h2>Edit Data Anggota</h2>

<form method="post">
    Nama<br>
    <input type="text" name="nama" value="<?= $d['nama']; ?>"><br><br>

    Alamat<br>
    <input type="text" name="alamat" value="<?= $d['alamat']; ?>"><br><br>

    No HP<br>
    <input type="text" name="no_hp" value="<?= $d['no_hp']; ?>"><br><br>

    <input type="submit" name="update" value="Update">
</form>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($koneksi, "UPDATE anggota SET 
        nama='$nama', 
        alamat='$alamat',
        no_hp='$no_hp'
        WHERE id='$id'
    ");

    echo "<script>alert('Data berhasil diupdate'); window.location='index.php';</script>";
}
?>
