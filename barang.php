<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", sans-serif;
            background: #f5f7fb;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .card {
            background: #fff;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }

        h3 {
            margin-bottom: 15px;
        }

        .form-grid {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 13px;
            margin-bottom: 5px;
            color: #555;
        }

        input {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #fafafa;
        }

        input:focus {
            background: #fff;
            border-color: #3b82f6;
        }

        .btn-primary {
            margin-top: 15px;
            padding: 10px 18px;
            border: none;
            background: #3b82f6;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #f1f5f9;
            padding: 12px;
            font-size: 13px;
            color: #475569;
            text-align: left;
        }

        td {
            padding: 12px;
            border-top: 1px solid #f0f0f0;
        }

        tr:hover {
            background: #f9fbff;
        }

        .empty {
            text-align: center;
            color: #888;
        }

        .btn-edit {
            color: #3b82f6;
            text-decoration: none;
            font-size: 13px;
            margin-right: 10px;
        }

        .btn-delete {
            color: #ef4444;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-edit:hover,
        .btn-delete:hover {
            text-decoration: underline;
        }

        .link {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            background: #e0e7ff;
            color: #3730a3;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
        }

        .link:hover {
            background: #c7d2fe;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Data Barang</h2>

    <!-- FORM TAMBAH -->
    <div class="card">
        <h3>Tambah Barang</h3>

        <form action="proses_barang.php" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" required>
                </div>
            </div>

            <button type="submit" name="tambah" class="btn-primary">Tambah</button>
        </form>
    </div>

    <!-- TABEL -->
    <div class="card">
        <h3>Daftar Barang</h3>

        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $q = mysqli_query($conn, "SELECT * FROM barang");

            if (mysqli_num_rows($q) == 0) {
                echo "<tr><td colspan='3' class='empty'>Belum ada data</td></tr>";
            } else {
                while ($d = mysqli_fetch_assoc($q)) {
                    echo "<tr>
                        <td>" . htmlspecialchars($d['nama_barang']) . "</td>
                        <td>" . htmlspecialchars($d['stok']) . "</td>
                        <td>
                            <a class='btn-edit' href='edit_barang.php?id=".$d['id_barang']."'>Edit</a>
                            <a class='btn-delete' href='proses_barang.php?hapus=".$d['id_barang']."' onclick=\"return confirm('Yakin hapus?')\">Hapus</a>
                        </td>
                    </tr>";
                }
            }
            ?>
            </tbody>
        </table>
    </div>

    <a class="link" href="index.php">← Kembali</a>

</div>

</body>
</html>