<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Kelompok</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #EFF1FB; padding: 40px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 12px; }
        h1 { color: #37436F; margin-bottom: 10px; }
        .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 25px; }
        .card-menu { display: block; padding: 20px; background: #DDE2FD; color: #37436F; text-decoration: none; border-radius: 10px; font-weight: bold; }
        .card-menu:hover { background: #37436F; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Panel Admin - Campus Freelancer Network</h1>
        <p>Silakan pilih menu pengelolaan data berdasarkan halaman masing-masing anggota:</p>
        
        <div class="menu-grid">
            <a href="admin_kontak.php" class="card-menu">Kelola Halaman Kontak (Indah Bunga Pertama)</a>
            <a href="#" class="card-menu">Kelola Halaman Beranda (Anggota 2)</a>
            <a href="#" class="card-menu">Kelola Katalog Jasa (Anggota 3)</a>
            <a href="#" class="card-menu">Kelola Detail Freelancer (Anggota 4)</a>
        </div>
    </div>
</body>
</html>