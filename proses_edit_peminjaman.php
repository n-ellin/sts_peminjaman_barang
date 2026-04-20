<?php 
include 'koneksi.php';

$id = $_POST['id'];
$tanggal_kembali = $_POST['tanggal_kembali'];

// ambil data lama
$old = mysqli_query($conn, "
    SELECT id_barang, tanggal_kembali 
    FROM peminjaman 
    WHERE id_peminjaman='$id'
");

$data = mysqli_fetch_assoc($old);

// update peminjaman
mysqli_query($conn, "
    UPDATE peminjaman 
    SET tanggal_kembali='$tanggal_kembali'
    WHERE id_peminjaman='$id'
");

if (empty($data['tanggal_kembali']) && !empty($tanggal_kembali)) {
    
    mysqli_query($conn, "
        UPDATE barang 
        SET stok = stok + 1 
        WHERE id_barang='".$data['id_barang']."'
    ");
}

header("Location: index.php");
exit;