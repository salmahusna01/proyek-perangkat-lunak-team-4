<?php
function getPeminjaman($koneksi){
    return $koneksi->query("SELECT * FROM peminjaman");
}

function tambahPeminjaman($koneksi, $id_buku, $id_anggota, $tgl_pinjam, $tgl_kembali){
    $stmt = $koneksi->prepare("INSERT INTO peminjaman (id_buku, id_anggota, tgl_pinjam, tgl_kembali) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $id_buku, $id_anggota, $tgl_pinjam, $tgl_kembali);
    return $stmt->execute();
}

function updatePeminjaman($koneksi, $id, $id_buku, $id_anggota, $tgl_pinjam, $tgl_kembali){
    $stmt = $koneksi->prepare("UPDATE peminjaman SET id_buku=?, id_anggota=?, tgl_pinjam=?, tgl_kembali=? WHERE id=?");
    $stmt->bind_param("iissi", $id_buku, $id_anggota, $tgl_pinjam, $tgl_kembali, $id);
    return $stmt->execute();
}

function hapusPeminjaman($koneksi, $id){
    $stmt = $koneksi->prepare("DELETE FROM peminjaman WHERE id=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>
