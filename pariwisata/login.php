<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // contoh sederhana verifikasi login (nanti bisa diganti pakai database)
    if ($email === 'kansa@gmail.com' && $password === '123') {
        $_SESSION['login'] = true;       // <== ganti jadi 'login' biar sama kayak di index
        $_SESSION['user'] = $email;      // optional, kalau mau simpan info user
        header("Location: http://localhost/app_cvkansa/frontend/index.php");
        exit();
    } else {
        echo "<script>alert('Email atau password salah!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(to bottom, #ffb6d9, #d0e6ff);
    }

    .container {
      width: 400px;
      padding: 40px;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 10px;
      box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    .user-icon {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: #ddd;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 20px auto;
      font-size: 30px;
    }

    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-size: 14px;
      font-weight: bold;
      color: #333;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border: none;
      background: #d9d9d9;
      border-radius: 5px;
      font-size: 14px;
      outline: none;
    }

    .register-link {
      margin-top: 10px;
      font-size: 14px;
      color: #333;
    }

    .register-link a {
      color: #ff3399;
      text-decoration: none;
      font-weight: bold;
    }

    .btn {
      margin-top: 20px;
      padding: 12px 20px;
      border: none;
      background: #d9d9d9;
      cursor: pointer;
      font-weight: bold;
      border-radius: 5px;
      transition: 0.3s;
    }

    .btn:hover {
      background: #bbb;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="user-icon">
      👤
    </div>
    <form method="POST" action="">
      <div class="form-group">
        <label for="email">EMAIL / USERNAME</label>
        <input type="text" name="email" id="email" placeholder="Masukkan email atau username" required>
      </div>
      <div class="form-group">
        <label for="password">PASSWORD</label>
        <input type="password" name="password" id="password" placeholder="Masukkan password" required>
      </div>
      <p class="register-link">Belum punya akun? <a href="#">Daftar</a></p>
      <button type="submit" class="btn">Masuk</button>
    </form>
  </div>

</body>
</html>
