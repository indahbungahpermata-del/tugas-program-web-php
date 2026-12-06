<?php
include 'koneksi.php';

// 1. CREATE: Tambah Informasi Kontak Baru
if (isset($_POST['tambah'])) {
    $judul  = trim($_POST['judul_info']);
    $detail = trim($_POST['detail_info']);
    if (!empty($judul) && !empty($detail)) {
        mysqli_query($conn, "INSERT INTO info_kontak (judul_info, detail_info) VALUES ('$judul', '$detail')");
        header("Location: admin_kontak.php");
        exit;
    }
}

// 2. UPDATE: Ubah Informasi Kontak berdasarkan ID
if (isset($_POST['update'])) {
    $id     = $_POST['id_info'];
    $judul  = trim($_POST['judul_info']);
    $detail = trim($_POST['detail_info']);
    if (!empty($judul) && !empty($detail)) {
        mysqli_query($conn, "UPDATE info_kontak SET judul_info='$judul', detail_info='$detail' WHERE id_info='$id'");
        header("Location: admin_kontak.php");
        exit;
    }
}

// 3. DELETE: Hapus Informasi Kontak berdasarkan ID
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM info_kontak WHERE id_info='$id'");
    header("Location: admin_kontak.php");
    exit;
}

// Ambil data untuk mode Edit jika tombol Edit diklik
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit   = $_GET['edit'];
    $res_edit  = mysqli_query($conn, "SELECT * FROM info_kontak WHERE id_info='$id_edit'");
    $edit_data = mysqli_fetch_assoc($res_edit);
}

// 4. READ: Ambil semua data info_kontak & pesan_kontak
$list_info  = mysqli_query($conn, "SELECT * FROM info_kontak");
$list_pesan = mysqli_query($conn, "SELECT * FROM pesan_kontak ORDER BY id_pesan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Kelola Kontak</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #EFF1FB; padding: 30px; color: #1e293b; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; }
        h1, h2 { color: #37436F; margin-bottom: 15px; }
        .nav-top { margin-bottom: 20px; }
        .nav-top a { text-decoration: none; color: #37436F; font-weight: bold; margin-right: 15px; }
        
        .form-box { background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #DDE2FD; margin-bottom: 25px; }
        input { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; margin-right: 10px; width: 35%; }
        button { background: #37436F; color: white; border: none; padding: 9px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 35px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #DDE2FD; color: #37436F; }
        .btn-edit { color: #d97706; font-weight: bold; text-decoration: none; margin-right: 10px; }
        .btn-hapus { color: #dc2626; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="admin_utama.php">← Kembali ke Admin Utama</a>
            <a href="kontak.php" target="_blank">Lihat Halaman UTS (kontak.php) ↗</a>
        </div>

        <h1>Kelola Informasi Kontak (Halaman UTS)</h1>

        <div class="form-box">
            <h3><?= $edit_data ? "Ubah Informasi Kontak" : "Tambah Informasi Kontak Baru"; ?></h3>
            <form method="POST" action="">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_info" value="<?= $edit_data['id_info']; ?>">
                <?php endif; ?>
                
                <input type="text" name="judul_info" placeholder="Judul (Contoh: WhatsApp / Instagram)" 
                       value="<?= $edit_data ? htmlspecialchars($edit_data['judul_info']) : ''; ?>" required>
                
                <input type="text" name="detail_info" placeholder="Isi detail kontak..." 
                       value="<?= $edit_data ? htmlspecialchars($edit_data['detail_info']) : ''; ?>" required>
                
                <?php if ($edit_data): ?>
                    <button type="submit" name="update">Simpan Perubahan</button>
                    <a href="admin_kontak.php" style="margin-left:10px; font-size:13px;">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah">Tambah Data</button>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Informasi</th>
                    <th>Detail Informasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($list_info)) : ?>
                <tr>
                    <td><?= $row['id_info']; ?></td>
                    <td><?= htmlspecialchars($row['judul_info']); ?></td>
                    <td><?= htmlspecialchars($row['detail_info']); ?></td>
                    <td>
                        <a href="admin_kontak.php?edit=<?= $row['id_info']; ?>" class="btn-edit">Ubah</a>
                        <a href="admin_kontak.php?hapus=<?= $row['id_info']; ?>" class="btn-hapus" 
                           onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2>Daftar Pesan Masuk dari Pengunjung</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th>Pesan</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($list_pesan)) : ?>
                <tr>
                    <td><?= htmlspecialchars($p['nama_lengkap']); ?></td>
                    <td><?= htmlspecialchars($p['email']); ?></td>
                    <td><?= htmlspecialchars($p['subjek']); ?></td>
                    <td><?= htmlspecialchars($p['isi_pesan']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>