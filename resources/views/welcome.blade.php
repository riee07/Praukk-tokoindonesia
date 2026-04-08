<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iventaris</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      text-align: center;
    }

    h1 {
      margin-bottom: 10px;
    }

    p {
      color: #666;
      margin-bottom: 30px;
    }

    .menu {
      display: flex;
      gap: 20px;
      justify-content: center;
    }

    .card {
      width: 200px;
      padding: 20px;
      border-radius: 10px;
      background: white;
      text-decoration: none;
      color: black;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .gudang {
      border-top: 4px solid #22c55e;
    }

    .admin {
      border-top: 4px solid #3b82f6;
    }

    .icon {
      font-size: 40px;
      margin-bottom: 10px;
    }

    .btn {
      margin-top: 15px;
      display: inline-block;
      padding: 8px 12px;
      border-radius: 6px;
      font-size: 14px;
      background: #eee;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Selamat Datang</h1>
  <p>Pilih dashboard</p>

  <div class="menu">
    <a href="/admin/barang" class="card admin">
      <div class="icon">🛡️</div>
      <h3>Admin</h3>
      <div class="btn">Masuk</div>
    </a>

    <a href="/gudang/distribusi" class="card gudang">
      <div class="icon">📦</div>
      <h3>Gudang</h3>
      <div class="btn">Masuk</div>
    </a>

    <a href="/gerai/transaksi" class="card gudang">
      <div class="icon">✌️</div>
      <h3>Gerai</h3>
      <div class="btn">Masuk</div>
    </a>
  </div>
</div>

</body>
</html>