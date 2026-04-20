<?php
include 'koneksi.php';

// TAMBAH
if (isset($_POST['tambah'])) {

    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "
        INSERT INTO barang (nama_barang, stok)
        VALUES ('$nama', '$stok')
    ");

    header("Location: barang.php");
    exit;
}

// UPDATE
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "
        UPDATE barang 
        SET nama_barang='$nama', stok='$stok'
        WHERE id_barang='$id'
    ");

    header("Location: barang.php"); // <- INI WAJIB
    exit;
}

// HAPUS
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    mysqli_query($conn, "
        DELETE FROM barang 
        WHERE id_barang='$id'
    ");

    header("Location: barang.php");
    exit;
}