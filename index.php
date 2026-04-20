<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman</title>
    <style>
        /* RESET */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

/* BODY */
body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: #f6f9fc;
    color: #1e293b;
}

/* CONTAINER */
.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 20px;
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* CARD */
.card {
    background: #ffffff;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.06);
}

/* FORM GRID */
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}

/* FORM */
.form-group label {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 5px;
    display: block;
}

input, select {
    width: 100%;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    font-size: 14px;
    background: #f8fafc;
    transition: 0.2s;
}

input:focus, select:focus {
    border-color: #3b82f6;
    background: #fff;
    outline: none;
}

/* BUTTON */
.btn-primary {
    margin-top: 10px;
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(59,130,246,0.3);
}

/* TABLE */
.table-wrapper {
    overflow-x: auto;
}

.table-modern {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.table-modern thead {
    background: #f1f5f9;
}

.table-modern th {
    text-align: left;
    padding: 12px;
    font-weight: 500;
    color: #475569;
}

.table-modern td {
    padding: 12px;
    border-top: 1px solid #f1f5f9;
}

/* ROW HOVER */
.table-modern tbody tr {
    transition: 0.15s;
}

.table-modern tbody tr:hover {
    background: #f9fbff;
}

/* TEXT */
.nama {
    font-weight: 600;
}

/* BADGE */
.badge-success {
    background: #dcfce7;
    color: #166534;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}

.badge-warning {
    background: #fef3c7;
    color: #92400e;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}

/* ACTION BUTTON */
.btn-edit {
    color: #3b82f6;
    text-decoration: none;
    font-size: 13px;
    margin-right: 10px;
    font-weight: 500;
}

.btn-edit:hover {
    text-decoration: underline;
}

.btn-delete {
    color: #ef4444;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
}

.btn-delete:hover {
    text-decoration: underline;
}

/* LINK */
.link {
    display: inline-block;
    margin-top: 10px;
    color: #3b82f6;
    text-decoration: none;
    font-size: 14px;
}

.link:hover {
    text-decoration: underline;
}
input[type="date"] {
    cursor: pointer;
}

/* ACTION BAR */
.action-bar {
    display: flex;
    justify-content: flex-end;
    margin-top: 10px;
}

/* SECONDARY BUTTON */
.btn-secondary {
    display: inline-block;
    padding: 10px 16px;
    border-radius: 10px;
    background: #e0ecff;
    color: #1d4ed8;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: 0.2s;
}

.btn-secondary:hover {
    background: #3b82f6;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(59,130,246,0.3);
}
    </style>
</head>
<body>

<div class="container">

    <h2>Sistem Peminjaman Barang</h2>


    <div class="card form-card">
        <h3>Form Peminjaman</h3>

        <form action="proses_tambah.php" method="POST">

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Peminjam</label>
                    <input type="text" name="nama" placeholder="Nama Peminjam" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" placeholder="Contoh: XI RPL 1" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Barang</label>
                    <select name="id_barang" required>
                        <option value="">Pilih Barang</option>
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM barang");

                        while ($d = mysqli_fetch_assoc($q)) {

                            $disabled = ($d['stok'] <= 0) ? 'disabled' : '';
                            $label = ($d['stok'] <= 0) 
                                ? $d['nama_barang'] . ' (Stok habis)' 
                                : $d['nama_barang'];

                            echo "<option value='$d[id_barang]' $disabled>$label</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" required>
                </div>
            </div>

            <button type="submit" class="btn-primary">Simpan Data</button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
            <h3>Data Peminjaman</h3>
            <a class="btn-secondary" href="barang.php">Kelola Barang</a>
        </div>

        <div class="table-wrapper">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Barang</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $data = mysqli_query($conn, "
                    SELECT 
                        p.id_peminjaman,
                        p.nama,
                        p.kelas,
                        b.nama_barang,
                        p.tanggal_pinjam,
                        p.tanggal_kembali
                    FROM peminjaman p
                    JOIN barang b ON p.id_barang = b.id_barang
                ");

                if (mysqli_num_rows($data) == 0) {
                    echo "<tr><td colspan='7' style='text-align:center'>Belum ada data</td></tr>";
                } else {
                    while ($row = mysqli_fetch_assoc($data)) {

                        $status = $row['tanggal_kembali'] ? 'Kembali' : 'Dipinjam';
                        $badge = $row['tanggal_kembali'] ? 'badge-success' : 'badge-warning';

                        echo "<tr>
                            <td class='nama'>".htmlspecialchars($row['nama'])."</td>
                            <td>".htmlspecialchars($row['kelas'])."</td>
                            <td>".htmlspecialchars($row['nama_barang'])."</td>
                            <td>".htmlspecialchars($row['tanggal_pinjam'])."</td>
                            <td>".($row['tanggal_kembali'] ? htmlspecialchars($row['tanggal_kembali']) : '-')."</td>
                            <td><span class='$badge'>$status</span></td>
                            <td>
                                <a class='btn-edit' href='edit_peminjaman.php?id=".$row['id_peminjaman']."'>Edit</a>
                                <a class='btn-delete' 
                                   href='hapus_peminjaman.php?id=".$row['id_peminjaman']."' 
                                   onclick=\"return confirm('Yakin hapus data?')\">
                                   Hapus
                                </a>
                            </td>
                        </tr>";
                    }
                }
                ?>
                </tbody>
            </table>
        </div>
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