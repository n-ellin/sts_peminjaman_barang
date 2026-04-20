<?php include 'koneksi.php'; ?>

<?php
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", sans-serif;
            background: #f5f7fb;
            margin: 0;
        }

        /* CENTER PERFECT */
        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* CARD */
        .card {
            width: 100%;
            max-width: 420px;

            background: #fff;
            padding: 30px;
            border-radius: 16px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }

        /* TITLE */
        h3 {
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: 600;
        }

        /* INPUT */
        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 16px;

            border-radius: 12px;
            border: 1px solid #e2e8f0;

            background: #f8fafc;
            font-size: 14px;

            transition: 0.2s;
        }

        input:focus {
            border-color: #3b82f6;
            background: #fff;
            outline: none;
        }

        /* BUTTON */
        button {
            width: 100%;
            padding: 13px;
            margin-top: 5px;

            border-radius: 12px;
            border: none;

            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;

            font-size: 14px;
            font-weight: 500;

            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(59,130,246,0.3);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h3>Edit Barang</h3>

        <form action="proses_barang.php" method="POST">
            <input type="hidden" name="id" value="<?= $d['id_barang'] ?>">

            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="<?= $d['nama_barang'] ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $d['stok'] ?>" required>

            <button type="submit" name="update">Update</button>
        </form>
    </div>
</div>

</body>
</html>