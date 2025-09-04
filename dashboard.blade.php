<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Login</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f8f7fc;
    }
    /* Sidebar */
    .sidebar {
      width: 220px;
      height: 100vh;
      background: linear-gradient(180deg, #e0c3fc, #f7d6f0);
      padding: 25px 15px;
      position: fixed;
      top: 0;
      left: 0;
      color: #333;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .sidebar h2 {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
      color: #4b2e83;
    }
    .sidebar ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .sidebar ul li {
      margin: 12px 0;
    }
    .sidebar ul li a {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: #333;
      font-weight: 500;
      padding: 10px 15px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .sidebar ul li a:hover {
      background: rgba(255,255,255,0.7);
      color: #4b2e83;
      font-weight: bold;
    }
    .logout-btn {
      background: #ff6b6b;
      color: white;
      padding: 12px;
      border-radius: 8px;
      text-align: center;
      font-weight: bold;
      text-decoration: none;
      display: block;
      margin-top: 20px;
      transition: 0.3s;
    }
    .logout-btn:hover {
      background: #e63946;
    }
    .footer {
      text-align: center;
      font-size: 12px;
      margin-top: 20px;
      color: #555;
    }

    /* Main Content */
    .main {
      margin-left: 240px;
      padding: 20px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }
    .header h1 {
      font-size: 24px;
      font-weight: bold;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 30px;
    }
    .card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      text-align: center;
    }
    .card h2 {
      font-size: 20px;
      margin-bottom: 10px;
    }
    .card p {
      font-size: 16px;
      color: #666;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }
    th {
      background: #f1e4fa;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <h2>Admin Panel</h2>
      <ul>
        <li><a href="#">🏠 Dashboard</a></li>
        <li><a href="#">👥 Data Login</a></li>
        <li><a href="#">📊 Aktivitas</a></li>
        <li><a href="#">⚙️ Pengaturan</a></li>
      </ul>
    </div>

    <div>
     <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="logout-btn">🚪 Logout</button>
</form>

      <div class="footer">© 2025 Admin Panel</div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main">
    <div class="header">
      <h1>Selamat Datang, Prissa</h1>
      <p>📅 4 September 2025</p>
    </div>

    <div class="cards">
      <div class="card">
        <h2>45</h2>
        <p>Total User</p>
      </div>
      <div class="card">
        <h2>12</h2>
        <p>Online Sekarang</p>
      </div>
      <div class="card">
        <h2>150</h2>
        <p>Login Hari Ini</p>
      </div>
      <div class="card">
        <h2>320</h2>
        <p>Aktivitas</p>
      </div>
    </div>

    <h2>📌 Data Login User</h2>
    <table>
      <tr>
        <th>Nama User</th>
        <th>Waktu Login</th>
        <th>Status</th>
      </tr>
      <tr>
        <td>Alya</td>
        <td>10:45 - 03/09/2025</td>
        <td>Online</td>
      </tr>
      <tr>
        <td>Budi</td>
        <td>09:30 - 03/09/2025</td>
        <td>Offline</td>
      </tr>
      <tr>
        <td>Citra</td>
        <td>08:15 - 03/09/2025</td>
        <td>Offline</td>
      </tr>
    </table>
  </div>
</body>
</html>
