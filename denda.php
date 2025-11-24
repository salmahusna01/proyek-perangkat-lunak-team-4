<?php
function getDenda($koneksi){
    return $koneksi->query("SELECT * FROM denda");
}

function tambahDenda($koneksi, $id_peminjaman, $jumlah){
    $stmt = $koneksi->prepare("INSERT INTO denda (id_peminjaman, jumlah) VALUES (?, ?)");
    $stmt->bind_param("ii", $id_peminjaman, $jumlah);
    return $stmt->execute();
}

function updateDenda($koneksi, $id, $jumlah){
    $stmt = $koneksi->prepare("UPDATE denda SET jumlah=? WHERE id=?");
    $stmt->bind_param("ii", $jumlah, $id);
    return $stmt->execute();
}

function hapusDenda($koneksi, $id){
    $stmt = $koneksi->prepare("DELETE FROM denda WHERE id=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>
