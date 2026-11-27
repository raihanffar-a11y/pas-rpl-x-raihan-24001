<?php
// Tahap C: menampilkan data gabungan
require 'koneksi.php';

$sql = "SELECT t.kode, t.rute, t.harga, k.nama_kereta
        FROM tiket t
        JOIN kereta k ON t.id_kereta = k.id_kereta
        ORDER BY k.nama_kereta ASC, t.harga DESC";
$data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tiket Kereta Api</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Navigasi atas (berdiri sendiri, tidak bergantung pada style.css) */
        body { padding: 0 20px 20px; }
        .navbar { display: flex; align-items: center; gap: 24px; background: #ffffff;
                  border-bottom: 1px solid #d1d5db; margin: 0 -20px; padding: 8px 24px; }
        .brand { display: flex; align-items: center; text-decoration: none; }
        .logo { height: 36px; width: auto; }
        .logo-teks { display: none; font-weight: bold; font-size: 24px; color: #1e3a8a; }
        .menu { list-style: none; margin: 0; padding: 0; display: flex; gap: 20px; }
        .menu-kanan { margin-left: auto; }
        .menu a { color: #6b7280; text-decoration: none; }
        .menu a:hover { color: #ea580c; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">
            <img src="KAI.png.jfif" alt="KAI" class="logo"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
            <span class="logo-teks">KAI</span>
        </a>
        <ul class="menu">
            <li><a href="index.php">Beranda</a></li>
        </ul>
        <ul class="menu menu-kanan">
            <li><a href="#">Login</a></li>
            <li><a href="#">Register</a></li>
        </ul>
    </nav>

    <header>
        <h1>Daftar Tiket Kereta Api</h1>
    </header>

    <main>
        <p>Jumlah data: <?= count($data) ?></p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Rute</th>
                    <th>Kereta</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($row['kode']) ?></td>
                    <td><?= htmlspecialchars($row['rute']) ?></td>
                    <td><?= htmlspecialchars($row['nama_kereta']) ?></td>
                    <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Layanan Tiket Kereta Api Indonesia</p>
    </footer>
</body>
</html>