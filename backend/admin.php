<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Wisata</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #fff8f0;
      padding: 40px;
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    a {
      text-decoration: none;
      color: #fff;
      background: #f2b880;
      padding: 8px 12px;
      border-radius: 5px;
      font-size: 14px;
    }
    a:hover { background: #e5a76e; }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }
    th { background: #f9e4c8; }
    img {
      width: 80px;
      height: 50px;
      object-fit: cover;
      border-radius: 8px;
    }
    .btn {
      padding: 6px 10px;
      border-radius: 5px;
      color: white;
    }
    .edit { background: #5bc0de; }
    .hapus { background: #d9534f; }
  </style>
</head>
<body>

  <h2>📍 Data Wisata</h2>
  <a href="tambah.php">+ Tambah Wisata</a><br><br>

  <table>
    <tr>
      <th>No</th>
      <th>Nama Wisata</th>
      <th>Lokasi</th>
      <th>Kategori</th>
      <th>Jam Buka</th>
      <th>Jam Tutup</th>
      <th>Gambar</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $query = mysqli_query($conn, "SELECT * FROM wisata");
    while ($row = mysqli_fetch_assoc($query)) {
    ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= $row['nama_wisata']; ?></td>
      <td><?= $row['lokasi']; ?></td>
      <td><?= $row['kategori']; ?></td>
      <td><?= $row['jam_buka']; ?></td>
      <td><?= $row['jam_tutup']; ?></td>
      <td>
        <img src="upload/<?= $row['gambar']; ?>" alt="Gambar">
      </td>
      <td>
        <a href="edit.php?id=<?= $row['id_wisata']; ?>" class="btn edit">Edit</a>
        <a href="hapus.php?id=<?= $row['id_wisata']; ?>" class="btn hapus" onclick="return confirm('Yakin ingin menghapus wisata ini?');">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>

</body>
</html>
