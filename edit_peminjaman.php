<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        p.id_peminjaman,
        s.nama,
        b.nama_barang,
        p.tanggal_kembali
    FROM peminjaman p
    JOIN siswa s ON p.id_siswa = s.id_siswa
    JOIN barang b ON p.id_barang = b.id_barang
    WHERE p.id_peminjaman = $id
"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengembalian Barang</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Inter", "Segoe UI", sans-serif;
            background: #f6f9fc;
            color: #1e293b;
        }

        .container {
            max-width: 520px;
            margin: 60px auto;
            padding: 0 15px;
        }

        .card {
            background: #ffffff;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }

        h3 {
            margin-bottom: 25px;
            font-weight: 600;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .info {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 15px;
            font-weight: 500;
            color: #1e293b;
        }

        label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 6px;
            display: block;
        }

        input[type="date"] {
            width: 100%;
            padding: 11px 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 14px;
            transition: 0.2s;
        }

        input[type="date"]:focus {
            border-color: #3b82f6;
            background: #fff;
            outline: none;
        }

        .action-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 10px;
            border: none;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(59,130,246,0.3);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .divider {
            height: 1px;
            background: #f1f5f9;
            margin: 20px 0;
        }
    </style>

</head>
<body>

<div class="container">

    <div class="card">
        <h3>Pengembalian Barang</h3>

        <div class="info-group">
            <div class="info">Nama</div>
            <div class="info-value"><?= htmlspecialchars($data['nama']) ?></div>
        </div>

        <div class="info-group">
            <div class="info">Barang</div>
            <div class="info-value"><?= htmlspecialchars($data['nama_barang']) ?></div>
        </div>

        <div class="divider"></div>

        <form method="POST">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali"
                value="<?= ($data['tanggal_kembali'] && $data['tanggal_kembali'] != '0000-00-00') 
                ? $data['tanggal_kembali'] 
                : '' ?>">

            <div class="action-group">
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary" name="update">Simpan</button>
            </div>
        </form>
    </div>

</div>

<script>
document.querySelectorAll('input[type="date"]').forEach(function(el) {
    el.addEventListener('focus', function() {
        this.showPicker && this.showPicker();
    });

    el.addEventListener('click', function() {
        this.showPicker && this.showPicker();
    });
});
</script>

</body>
</html>

<?php
if (isset($_POST['update'])) {

    $tanggal_kembali = $_POST['tanggal_kembali'];

    $old = mysqli_query($conn, "
        SELECT id_barang, tanggal_kembali 
        FROM peminjaman 
        WHERE id_peminjaman=$id
    ");

    $oldData = mysqli_fetch_assoc($old);

    $tanggal_sql = ($tanggal_kembali == '') ? "NULL" : "'$tanggal_kembali'";

    mysqli_query($conn, "
        UPDATE peminjaman 
        SET tanggal_kembali = $tanggal_sql
        WHERE id_peminjaman=$id
    ");

    if (empty($oldData['tanggal_kembali']) && !empty($tanggal_kembali)) {
        mysqli_query($conn, "
            UPDATE barang 
            SET stok = stok + 1 
            WHERE id_barang='".$oldData['id_barang']."'
        ");
    }

    if (!empty($oldData['tanggal_kembali']) && empty($tanggal_kembali)) {
        mysqli_query($conn, "
            UPDATE barang 
            SET stok = stok - 1 
            WHERE id_barang='".$oldData['id_barang']."'
        ");
    }

    header("Location: index.php");
    exit;
}
?>