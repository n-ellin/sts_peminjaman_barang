<?php
include 'koneksi.php';

$nama = trim($_POST['nama']);
$kelas = trim($_POST['kelas']);
$id_barang = $_POST['id_barang'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];

if ($nama == '' || $kelas == '' || $id_barang == '' || $tanggal_pinjam == '') {
    die("ERROR: data tidak lengkap");
}

$nama = mysqli_real_escape_string($conn, $nama);
$kelas = mysqli_real_escape_string($conn, $kelas);

// cek apakah siswa sudah ada
$cek = mysqli_query($conn, "
    SELECT id_siswa 
    FROM siswa 
    WHERE nama='$nama' AND kelas='$kelas'
");

$data = mysqli_fetch_assoc($cek);

if ($data) {
    $id_siswa = $data['id_siswa'];
} else {
    // kalau belum ada → insert siswa
    mysqli_query($conn, "
        INSERT INTO siswa (nama, kelas) 
        VALUES ('$nama','$kelas')
    ");

    $id_siswa = mysqli_insert_id($conn);
}

mysqli_begin_transaction($conn);

mysqli_begin_transaction($conn);

try {

    // cek siswa
    $cek = mysqli_query($conn, "
        SELECT id_siswa 
        FROM siswa 
        WHERE nama='$nama' AND kelas='$kelas'
    ");

    $data = mysqli_fetch_assoc($cek);

    if ($data) {
        $id_siswa = $data['id_siswa'];
    } else {
        $insertSiswa = mysqli_query($conn, "
            INSERT INTO siswa (nama, kelas) 
            VALUES ('$nama','$kelas')
        ");

        if (!$insertSiswa) {
            throw new Exception("Gagal insert siswa");
        }

        $id_siswa = mysqli_insert_id($conn);
    }

    // cek stok
    $cekStok = mysqli_query($conn, "
        SELECT stok FROM barang WHERE id_barang='$id_barang' FOR UPDATE
    ");

    $dataStok = mysqli_fetch_assoc($cekStok);

    if (!$dataStok) {
        throw new Exception("Barang tidak ditemukan");
    }

    if ($dataStok['stok'] <= 0) {
        throw new Exception("Stok habis!");
    }

    // insert peminjaman
    $insertPinjam = mysqli_query($conn, "
        INSERT INTO peminjaman 
        (id_siswa, id_barang, tanggal_pinjam, tanggal_kembali, nama, kelas)
        VALUES 
        ('$id_siswa','$id_barang','$tanggal_pinjam', NULL, '$nama', '$kelas')
    ");

    if (!$insertPinjam) {
        throw new Exception("Gagal simpan peminjaman");
    }

    // update stok
    $updateStok = mysqli_query($conn, "
        UPDATE barang 
        SET stok = stok - 1
        WHERE id_barang='$id_barang'
    ");

    if (!$updateStok) {
        throw new Exception("Gagal update stok");
    }

    mysqli_commit($conn);

} catch (Exception $e) {
    mysqli_rollback($conn);
    die($e->getMessage());
}

header("Location: index.php");
exit;