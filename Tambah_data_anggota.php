<?php include "koneksi.php"; ?>

<h2>Tambah Data Anggota</h2>

<form method="post">
    Nama<br>
    <input type="text" name="nama"><br><br>

    Alamat<br>
    <input type="text" name="alamat"><br><br>

    No HP<br>
    <input type="text" name="no_hp"><br><br>

    <input type="submit" name="simpan" value="Simpan">
</form>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($koneksi, "INSERT INTO anggota (nama, alamat, no_hp) 
        VALUES ('$nama', '$alamat', '$no_hp')");

    echo "<script>alert('Data berhasil ditambahkan'); window.location='index.php';</script>";
}
?>
