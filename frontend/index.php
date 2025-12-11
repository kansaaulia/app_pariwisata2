<?php
session_start();

// kalau belum login, kembalikan ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: ../pariwisata/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore Indonesia</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: linear-gradient(to bottom, #e3d4ff, #ffcce5);
    }

    /* HEADER */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      background: white;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }
    header input[type="text"] {
      width: 60%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 20px;
      font-size: 14px;
      outline: none;
      transition: 0.3s;
    }
    header input[type="text"]:focus {
      border-color: #c77dff;
      box-shadow: 0 0 5px rgba(199, 125, 255, 0.5);
    }

    /* Logout Button */
    .logout-btn {
      padding: 8px 18px;
      border: none;
      background: linear-gradient(135deg, #c77dff, #ff8fab);
      color: white;
      border-radius: 25px;
      cursor: pointer;
      font-weight: bold;
      font-size: 14px;
      transition: 0.3s;
    }
    .logout-btn:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* NAV */
    nav {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin: 20px 0;
      flex-wrap: wrap;
    }
    nav button {
      padding: 8px 16px;
      border: none;
      border-radius: 20px;
      background: #eee;
      cursor: pointer;
      font-weight: 500;
      transition: 0.3s;
    }
    nav button:hover {
      background: linear-gradient(135deg, #c77dff, #ff8fab);
      color: white;
    }

    /* ABOUT SECTION */
    .about {
      background: white;
      padding: 40px;
      margin: 30px 20px;
      border-radius: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    .about h2 {
      margin-bottom: 10px;
      color: #7b2cbf;
    }
    .about p {
      font-size: 15px;
      color: #555;
      line-height: 1.7;
    }

    /* CARD GRID */
    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      padding: 20px 30px;
    }
    .card {
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    .card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
    }
    .card .info {
      padding: 15px;
    }
    .card h3 {
      margin: 0;
      font-size: 18px;
      color: #5e17eb;
    }
    .card p {
      color: gray;
      margin: 5px 0;
      font-size: 14px;
    }
    .card .actions {
      display: flex;
      justify-content: space-between;
      margin-top: 10px;
    }
    .card button {
      padding: 7px 13px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-size: 13px;
      transition: 0.3s;
    }
    .btn-add {
      background: #f3e8ff;
      color: #7b2cbf;
    }
    .btn-detail {
      background: #c77dff;
      color: white;
    }
    .btn-add:hover, .btn-detail:hover {
      transform: scale(1.05);
    }

    /* FAVORITE SECTION */
    .favorite {
      padding: 40px;
    }
    .favorite h2 {
      color: #7b2cbf;
      margin-bottom: 20px;
    }

    /* FOOTER */
    footer {
      background: white;
      padding: 30px;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      font-size: 13px;
      box-shadow: 0 -3px 10px rgba(0,0,0,0.1);
    }
    footer div {
      width: 23%;
      min-width: 200px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <header>
    <input type="text" placeholder="Silakan cari destinasi...">
    <button class="logout-btn" onclick="window.location.href='../pariwisata/logout.php'">Logout</button>
  </header>
</body>


  <nav>
  <button onclick="window.location.href='index.php'">Home</button>
  <button onclick="window.location.href='kategori.php?id=1'">Pantai</button>
  <button onclick="window.location.href='kategori.php?id=2'">Gunung</button>
  <button onclick="window.location.href='kategori.php?id=3'">Budaya</button>
  <button onclick="window.location.href='kategori.php?id=4'">Sejarah</button>
</nav>

  <section class="about">
    <h2>Tentang Yogyakarta</h2>
    <p>
      Yogyakarta adalah salah satu destinasi wisata populer di Indonesia yang dikenal
      sebagai kota budaya dan pendidikan. Selain kaya akan sejarah, kota ini juga 
      menawarkan berbagai tempat wisata mulai dari pantai, gunung, hingga candi 
      bersejarah. Suasananya yang ramah membuat Yogyakarta mendapat julukan 
      <em>Kota Istimewa</em>.
    </p>
  </section>

  <div class="container">
    <div class="card">
      <img src="img/pantai.jpeg" alt="Pantai Menganti">
      <div class="info">
        <h3>Pantai Menganti</h3>
        <p>Yogyakarta</p>
        <div class="actions">
          <button class="btn-add">Tambah</button>
          <button class="btn-detail">Detail</button>
        </div>
      </div>
    </div>

    <div class="card">
      <img src="img/merapi.jpeg" alt="Gunung Merapi">
      <div class="info">
        <h3>Gunung Merapi</h3>
        <p>Yogyakarta</p>
        <div class="actions">
          <button class="btn-add">Tambah</button>
          <button class="btn-detail">Detail</button>
        </div>
      </div>
    </div>

    <div class="card">
      <img src="img/taman pintar.jpeg" alt="Taman Pintar">
      <div class="info">
        <h3>Taman Pintar DIY</h3>
        <p>Yogyakarta</p>
        <div class="actions">
          <button class="btn-add">Tambah</button>
          <button class="btn-detail">Detail</button>
        </div>
      </div>
    </div>
  </div>

  <div class="favorite">
    <h2>Tempat Wisata Favorit Saya</h2>
    <div class="card" style="max-width:300px;">
      <img src="img/pantai.jpeg" alt="Pantai Menganti">
      <div class="info">
        <h3>Pantai Menganti</h3>
        <p>Yogyakarta</p>
        <button class="btn-add">Favorit</button>
      </div>
    </div>
  </div>

  <footer>
    <div>
      <h4>Navigasi Cepat</h4>
      <p>Destinasi Populer<br>Paket Wisata<br>Galeri Foto<br>Artikel & Blog<br>Tentang Kami</p>
    </div>
    <div>
      <h4>Kontak Kami</h4>
      <p>Alamat: Jl. Merdeka No.45, Jakarta Pusat<br>Telp: 021-3456789<br>Email: info@exploreid.com</p>
    </div>
    <div>
      <h4>Mitra & Dukungan</h4>
      <p>Dukungan dari Kementerian Pariwisata & Ekonomi Kreatif RI</p>
    </div>
    <div>
      <h4>Social Media</h4>
      <p>Ikuti kami:<br>Instagram | TikTok | YouTube</p>
    </div>
  </footer>

  <script>
    function logout() {
      // Nanti kalau udah ada PHP session bisa ganti ke header("Location: login.php")
      window.location.href = "../login.php";
    }
  </script>
</body>
</html>
