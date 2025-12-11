<?php
include '../backend/koneksi.php'; // koneksi dari backend

$id_kategori = $_GET['id'] ?? '';

$queryKategori = "SELECT * FROM kategori WHERE id_kategori = '$id_kategori'";
$resultKategori = mysqli_query($koneksi, $queryKategori);
$kategori = mysqli_fetch_assoc($resultKategori);

if (!$kategori) {
  echo "<h2>Kategori tidak ditemukan.</h2>";
  exit;
}

$queryWisata = "SELECT * FROM wisata WHERE id_kategori = '$id_kategori'";
$resultWisata = mysqli_query($koneksi, $queryWisata);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($kategori['nama_kategori']) ?> - Pariwisata</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
    }

    h2 {
      text-align: center;
      margin: 20px 0;
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
      padding: 20px;
    }

    .card {
      width: 260px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.2s;
    }

    .card:hover {
      transform: scale(1.03);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-content {
      padding: 15px;
    }

    .card-content h3 {
      margin: 0;
      font-size: 18px;
      color: #333;
    }

    .card-content p {
      font-size: 14px;
      color: #555;
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <h2>Kategori: <?= htmlspecialchars($kategori['nama_kategori']) ?></h2>

  <div class="container">
    <?php while ($row = mysqli_fetch_assoc($resultWisata)) : ?>
      <div class="card">
        <img src="../uploads/<?= htmlspecialchars($row['gambar'] ?? 'default.jpg') ?>" alt="<?= htmlspecialchars($row['nama_wisata']) ?>">
        <div class="card-content">
          <h3><?= htmlspecialchars($row['nama_wisata']) ?></h3>
          <p><?= htmlspecialchars($row['lokasi']) ?></p>
          <p><?= htmlspecialchars($row['deskripsi']) ?></p>
        </div>
      </div>
    <?php endwhile; ?>

    <?php if (mysqli_num_rows($resultWisata) === 0): ?>
      <p style="text-align:center; color:#777;">Belum ada wisata di kategori ini.</p>
    <?php endif; ?>
  </div>
</body>
</html>
