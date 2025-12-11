<?php
include '../backend/koneksi.php'; // koneksi dari folder backend

$query = "SELECT * FROM kategori";
$result = mysqli_query($koneksi, $query);
?>

<nav>
  <button onclick="window.location.href='index.php'">Home</button>

  <?php while ($row = mysqli_fetch_assoc($result)) : ?>
    <button onclick="window.location.href='kategori.php?id=<?= $row['id_kategori'] ?>'">
      <?= htmlspecialchars($row['nama_kategori']) ?>
    </button>
  <?php endwhile; ?>
</nav>

<style>
  nav {
    display: flex;
    gap: 10px;
    background: #f3f3f3;
    padding: 10px 20px;
    border-radius: 10px;
    justify-content: center;
  }
  button {
    background: #d9d9d9;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
  }
  button:hover {
    background: #bbb;
  }
</style>
