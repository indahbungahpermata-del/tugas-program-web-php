<?php
include 'koneksi.php';

$pesan_sukses = "";

if (isset($_POST['kirim_pesan'])) {
    $nama   = htmlspecialchars($_POST['nama_lengkap']);
    $email  = htmlspecialchars($_POST['email']);
    $subjek = htmlspecialchars($_POST['subjek']);
    $pesan  = htmlspecialchars($_POST['isi_pesan']);

    if (!empty($nama) && !empty($email) && !empty($subjek) && !empty($pesan)) {
        $query = "INSERT INTO pesan_kontak (nama_lengkap, email, subjek, isi_pesan) VALUES ('$nama', '$email', '$subjek', '$pesan')";
        if (mysqli_query($conn, $query)) {
            $pesan_sukses = "Pesan Anda berhasil terkirim ke database!";
        }
    }
}

$data_info  = mysqli_query($conn, "SELECT * FROM info_kontak");
$data_pesan = mysqli_query($conn, "SELECT * FROM pesan_kontak ORDER BY id_pesan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak - Campus Freelancer Network</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background-color: #f3f5fc; color: #1e293b; }
    .app-container { display: flex; min-height: 100vh; }
    .sidebar { width: 250px; background: #ffffff; border-right: 1px solid #e2e8f0; padding: 24px 16px; display: flex; flex-direction: column; }
    .brand { display: flex; align-items: center; gap: 12px; padding: 0 8px 24px 8px; }
    .logo-icon { width: 32px; height: 32px; background: #37436F; color: #ffffff; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; }
    .brand-name { font-weight: 700; font-size: 16px; color: #0f172a; }
    .menu-label { font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: 0.05em; padding: 0 12px 12px 12px; }
    .menu-list { display: flex; flex-direction: column; gap: 4px; }
    .menu-item { display: flex; align-items: center; gap: 12px; padding: 10px 12px; text-decoration: none; color: #475569; font-size: 14px; border-radius: 8px; }
    .menu-item.active { background: #DDE2FD; color: #37436F; font-weight: 600; }
    .square-icon { width: 8px; height: 8px; border-radius: 2px; background: currentColor; opacity: 0.6; }
    .main-wrapper { flex: 1; display: flex; flex-direction: column; }
    .top-header { background: #ffffff; padding: 18px 32px; border-bottom: 1px solid #e2e8f0; }
    .top-header h1 { font-size: 18px; font-weight: 600; color: #0f172a; }
    .content-body { padding: 32px; max-width: 960px; }
    .identitas { font-size: 13px; color: #64748b; margin-bottom: 6px; font-weight: 500; }
    .subtitle { font-size: 11px; font-weight: 700; color: #37436F; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 4px; }
    .main-title { font-size: 26px; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
    .description { font-size: 14px; color: #64748b; margin-bottom: 24px; }
    .form-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 28px; }
    .card-title { font-size: 16px; font-weight: 600; color: #0f172a; margin-bottom: 18px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { margin-bottom: 16px; }
    label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
    .button-group { display: flex; gap: 10px; margin-top: 8px; }
    .btn { padding: 10px 18px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; }
    .btn-primary { background: #37436F; color: #ffffff; }
    .btn-outline { background: #ffffff; color: #334155; border: 1px solid #cbd5e1; }
    .info-section-title { font-size: 16px; font-weight: 600; color: #0f172a; margin-bottom: 14px; }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 32px; }
    .info-card { background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #37436F; border-radius: 10px; padding: 18px; }
    .info-card h4 { font-size: 14px; font-weight: 700; color: #37436F; margin-bottom: 4px; }
    .info-card p { font-size: 14px; color: #475569; }
    .table-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; }
    .custom-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .custom-table th, .custom-table td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
    .custom-table th { background: #f8fafc; color: #475569; }
  </style>
</head>
<body>
  <div class="app-container">
    <aside class="sidebar">
      <div class="brand">
        <div class="logo-icon">C</div>
        <span class="brand-name">CampusFreelance</span>
      </div>
      <div class="menu-label">MENU UTAMA</div>
      <nav class="menu-list">
        <a href="#" class="menu-item"><span class="square-icon"></span><span>Dashboard</span></a>
        <a href="#" class="menu-item"><span class="square-icon"></span><span>Freelance</span></a>
        <a href="#" class="menu-item"><span class="square-icon"></span><span>Detail Freelancer</span></a>
        <a href="#" class="menu-item"><span class="square-icon"></span><span>Peta Freelancer</span></a>
        <a href="kontak.php" class="menu-item active"><span class="square-icon"></span><span>Kontak</span></a>
        <a href="#inbox" class="menu-item"><span class="square-icon"></span><span>Pesan Masuk</span></a>
        <a href="admin_utama.php" class="menu-item" style="margin-top: 16px; background: #37436F; color: #fff; font-weight: 600;">
          <span class="square-icon"></span><span>Halaman Admin</span>
        </a>
      </nav>
    </aside>
    <div class="main-wrapper">
      <header class="top-header"><h1>Kontak</h1></header>
      <main class="content-body">
        <p class="identitas">CFN-05 Indah Bunga Permata &bull; NIM: 20251320006</p>
        <div class="subtitle">HUBUNGI KAMI</div>
        <h2 class="main-title">Ada yang ingin ditanyakan?</h2>
        <p class="description">Kirim masukan atau pertanyaan kepada tim Campus Freelancer Network.</p>

        <?php if ($pesan_sukses != ""): ?>
          <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px;">
            <?= $pesan_sukses; ?>
          </div>
        <?php endif; ?>

        <div class="form-card">
          <h3 class="card-title">Kirim pesan</h3>
          <form method="POST" action="">
            <div class="form-row">
              <div class="form-group">
                <label>Nama lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Masukkan nama" required>
              </div>
              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="nama@contoh.com" required>
              </div>
            </div>
            <div class="form-group">
              <label>Subjek</label>
              <select name="subjek" required>
                <option value="" disabled selected>Pilih subjek pesan</option>
                <option value="Pertanyaan Umum">Pertanyaan Umum</option>
                <option value="Kerjasama">Kerjasama</option>
                <option value="Laporan Kendala">Laporan Kendala</option>
              </select>
            </div>
            <div class="form-group">
              <label>Pesan</label>
              <textarea name="isi_pesan" id="pesan" rows="4" placeholder="Tulis pesan Anda" required></textarea>
            </div>
            <div class="button-group">
              <button type="submit" name="kirim_pesan" class="btn btn-primary">Kirim pesan</button>
              <button type="button" id="btnSample" class="btn btn-outline">Contoh pesan</button>
            </div>
          </form>
        </div>

        <div class="info-section">
          <h3 class="info-section-title">Informasi kontak</h3>
          <div class="info-grid">
            <?php while ($row = mysqli_fetch_assoc($data_info)) : ?>
              <div class="info-card">
                <h4><?= htmlspecialchars($row['judul_info']); ?></h4>
                <p><?= htmlspecialchars($row['detail_info']); ?></p>
              </div>
            <?php endwhile; ?>
          </div>
        </div>

        <div id="inbox" class="table-card">
          <h3 class="card-title">Pesan Masuk Terbaru</h3>
          <table class="custom-table">
            <thead>
              <tr><th>Nama</th><th>Email</th><th>Subjek</th><th>Pesan</th><th>Waktu</th></tr>
            </thead>
            <tbody>
              <?php while ($p = mysqli_fetch_assoc($data_pesan)) : ?>
              <tr>
                <td><strong><?= htmlspecialchars($p['nama_lengkap']); ?></strong></td>
                <td><?= htmlspecialchars($p['email']); ?></td>
                <td><?= htmlspecialchars($p['subjek']); ?></td>
                <td><?= htmlspecialchars($p['isi_pesan']); ?></td>
                <td><?= $p['tanggal_kirim']; ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>
  <script>
    document.getElementById('btnSample').addEventListener('click', function() {
      const box = document.getElementById('pesan');
      box.value = box.value === "" ? "Halo tim CampusFreelance, saya ingin menanyakan cara mendaftar proyek mahasiswa." : "";
    });
  </script>
</body>
</html>