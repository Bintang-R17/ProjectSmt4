<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Petugas - Sistem Kesehatan</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
    }

    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 280px;
      height: 100vh;
      background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
      color: white;
      padding: 20px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
      z-index: 1000;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 1.5rem;
      font-weight: 600;
      padding-bottom: 20px;
      border-bottom: 2px solid rgba(255,255,255,0.2);
    }

    .sidebar ul {
      list-style: none;
    }

    .sidebar ul li {
      margin-bottom: 15px;
    }

    .sidebar ul li a {
      color: white;
      text-decoration: none;
      padding: 12px 15px;
      display: block;
      border-radius: 10px;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .sidebar ul li a:hover {
      background: rgba(255,255,255,0.2);
      transform: translateX(5px);
    }

    .sidebar ul li a i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
    }

    .main-content {
      margin-left: 280px;
      padding: 20px;
    }

    .navbar {
      background: white;
      padding: 20px 30px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .navbar h1 {
      color: #2c3e50;
      font-size: 1.8rem;
      font-weight: 600;
    }

    .profile {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .profile i {
      font-size: 1.5rem;
      color: #3498db;
      cursor: pointer;
    }

    .dropdown {
      position: relative;
      cursor: pointer;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      right: 0;
      top: 100%;
      background: white;
      min-width: 160px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      border-radius: 10px;
      z-index: 1;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .dropdown-content a {
      color: black;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
    }

    .dropdown-content a:hover {
      background: #f1f1f1;
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .card {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #3498db, #2ecc71, #f39c12, #e74c3c);
    }

    .card h3 {
      color: #2c3e50;
      margin-bottom: 15px;
      font-size: 1.1rem;
      font-weight: 600;
    }

    .card p {
      font-size: 2.5rem;
      font-weight: 700;
      color: #3498db;
      margin-bottom: 10px;
    }

    .card .trend {
      font-size: 0.9rem;
      color: #27ae60;
      font-weight: 500;
    }

    .card .trend.down {
      color: #e74c3c;
    }

    .charts-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 20px;
      margin-bottom: 30px;
    }

    .chart-container {
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .chart-container h3 {
      color: #2c3e50;
      margin-bottom: 20px;
      font-size: 1.3rem;
      font-weight: 600;
    }

    .activity-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 30px;
    }

    .activity-card {
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .activity-card h3 {
      color: #2c3e50;
      margin-bottom: 20px;
      font-size: 1.2rem;
      font-weight: 600;
    }

    .activity-item {
      display: flex;
      align-items: center;
      padding: 15px;
      margin-bottom: 10px;
      background: #f8f9fa;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .activity-item:hover {
      background: #e3f2fd;
      transform: translateX(5px);
    }

    .activity-item i {
      font-size: 1.5rem;
      margin-right: 15px;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      color: white;
    }

    .activity-item .info {
      flex: 1;
    }

    .activity-item .info h4 {
      color: #2c3e50;
      font-size: 1rem;
      margin-bottom: 5px;
    }

    .activity-item .info p {
      color: #7f8c8d;
      font-size: 0.85rem;
    }

    .activity-item .time {
      color: #95a5a6;
      font-size: 0.8rem;
    }

    .features {
      margin-bottom: 30px;
    }

    .features h2 {
      color: #2c3e50;
      margin-bottom: 25px;
      font-size: 1.5rem;
      font-weight: 600;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .feature-item {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease;
    }

    .feature-item:hover {
      transform: translateY(-5px);
    }

    .feature-item i {
      font-size: 3rem;
      color: #3498db;
      margin-bottom: 20px;
    }

    .feature-item h4 {
      color: #2c3e50;
      margin-bottom: 15px;
      font-size: 1.2rem;
      font-weight: 600;
    }

    .feature-item button {
      background: linear-gradient(135deg, #3498db, #2ecc71);
      color: white;
      border: none;
      padding: 12px 30px;
      border-radius: 25px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 1rem;
    }

    .feature-item button:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
    }

    .quick-stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 30px;
    }

    .quick-stat {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 3px 15px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .quick-stat i {
      font-size: 2rem;
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      color: white;
    }

    .quick-stat .info h4 {
      color: #2c3e50;
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .quick-stat .info p {
      color: #7f8c8d;
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .charts-grid {
        grid-template-columns: 1fr;
      }
      
      .activity-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2><i class="fas fa-user-shield"></i> Dashboard Petugas</h2>
    <ul>
      <li><a href="index.php?page=dashboard-petugas"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="index.php?page=list-pasien-petugas"><i class="fas fa-users"></i> Data Pasien</a></li>
      <li><a href="index.php?page=list-jadwal-petugas"><i class="fas fa-calendar-alt"></i> Riwayat Penjadwalan</a></li>
      <li><a href="index.php?page=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header class="navbar">
      <div class="welcome">
        <h1>Dashboard Petugas Kesehatan</h1>
      </div>
      <div class="profile">
        <i class="fas fa-bell"></i>
        <div class="dropdown">
          <i class="fas fa-user-circle"></i> Petugas
          <div class="dropdown-content">
            <a href="#">Profile</a>
            <a href="#">Pengaturan</a>
            <a href="index.php?page=logout">Logout</a>
          </div>
        </div>
      </div>
    </header>

    <!-- Statistik Utama -->
    <section class="stats">
      <div class="card">
        <h3><i class="fas fa-clipboard-list"></i> Antrian Hari Ini</h3>
        <p>8</p>
        <span class="trend"><i class="fas fa-arrow-up"></i> +12% dari kemarin</span>
      </div>
      <div class="card">
        <h3><i class="fas fa-user-plus"></i> Pasien Baru</h3>
        <p>5</p>
        <span class="trend"><i class="fas fa-arrow-up"></i> +25% minggu ini</span>
      </div>
      <div class="card">
        <h3><i class="fas fa-paper-plane"></i> Rujukan</h3>
        <p>2</p>
        <span class="trend down"><i class="fas fa-arrow-down"></i> -5% dari kemarin</span>
      </div>
      <div class="card">
        <h3><i class="fas fa-heartbeat"></i> Kunjungan Bulan Ini</h3>
        <p>156</p>
        <span class="trend"><i class="fas fa-arrow-up"></i> +8% dari bulan lalu</span>
      </div>
    </section>

    <!-- Quick Stats -->
    <section class="quick-stats">
      <div class="quick-stat">
        <i class="fas fa-user-md" style="background: #3498db;"></i>
        <div class="info">
          <h4>3</h4>
          <p>Dokter Bertugas</p>
        </div>
      </div>
      <div class="quick-stat">
        <i class="fas fa-bed" style="background: #2ecc71;"></i>
        <div class="info">
          <h4>12</h4>
          <p>Tempat Tidur Tersedia</p>
        </div>
      </div>
      <div class="quick-stat">
        <i class="fas fa-pills" style="background: #f39c12;"></i>
        <div class="info">
          <h4>45</h4>
          <p>Obat Tersedia</p>
        </div>
      </div>
      <div class="quick-stat">
        <i class="fas fa-ambulance" style="background: #e74c3c;"></i>
        <div class="info">
          <h4>2</h4>
          <p>Ambulans Siaga</p>
        </div>
      </div>
    </section>

    <!-- Charts -->
    <section class="charts-grid">
      <div class="chart-container">
        <h3><i class="fas fa-chart-line"></i> Trend Kunjungan Pasien (7 Hari Terakhir)</h3>
        <canvas id="visitChart"></canvas>
      </div>
      <div class="chart-container">
        <h3><i class="fas fa-chart-pie"></i> Distribusi Pasien</h3>
        <canvas id="patientChart"></canvas>
      </div>
    </section>

    <!-- Activity -->
    <section class="activity-grid">
      <div class="activity-card">
        <h3><i class="fas fa-clock"></i> Aktivitas Terbaru</h3>
        <div class="activity-item">
          <i class="fas fa-user-plus" style="background: #3498db;"></i>
          <div class="info">
            <h4>Pasien Baru Terdaftar</h4>
            <p>Siti Nurhaliza - Pemeriksaan Umum</p>
          </div>
          <span class="time">10 menit lalu</span>
        </div>
        <div class="activity-item">
          <i class="fas fa-paper-plane" style="background: #2ecc71;"></i>
          <div class="info">
            <h4>Rujukan Dikirim</h4>
            <p>Ahmad Fauzi - Rujukan ke RS Umum</p>
          </div>
          <span class="time">25 menit lalu</span>
        </div>
        <div class="activity-item">
          <i class="fas fa-pills" style="background: #f39c12;"></i>
          <div class="info">
            <h4>Obat Diresepkan</h4>
            <p>Maria Sari - Amoxicillin 500mg</p>
          </div>
          <span class="time">1 jam lalu</span>
        </div>
      </div>
      
      <div class="activity-card">
        <h3><i class="fas fa-calendar-check"></i> Jadwal Hari Ini</h3>
        <div class="activity-item">
          <i class="fas fa-user-md" style="background: #9b59b6;"></i>
          <div class="info">
            <h4>Dr. Budi Santoso</h4>
            <p>Poliklinik Umum - 08:00-12:00</p>
          </div>
          <span class="time">Aktif</span>
        </div>
        <div class="activity-item">
          <i class="fas fa-user-nurse" style="background: #e91e63;"></i>
          <div class="info">
            <h4>Perawat Sari</h4>
            <p>Ruang Rawat Inap - 12:00-20:00</p>
          </div>
          <span class="time">Shift siang</span>
        </div>
        <div class="activity-item">
          <i class="fas fa-heartbeat" style="background: #00bcd4;"></i>
          <div class="info">
            <h4>Pemeriksaan Khusus</h4>
            <p>EKG - 14:00-16:00</p>
          </div>
          <span class="time">Mendatang</span>
        </div>
      </div>
    </section>

    <!-- Menu Petugas -->
    <section class="features">
      <h2><i class="fas fa-briefcase-medical"></i> Menu Petugas</h2>
      <div class="feature-grid">
        <div class="feature-item">
          <i class="fas fa-user-plus"></i>
          <h4>Tambah Pasien</h4>
          <button onclick="location.href='index.php?page=tambah-pasien'">Tambah</button>
        </div>
        <div class="feature-item">
          <i class="fas fa-paper-plane"></i>
          <h4>Kelola Rujukan</h4>
          <button onclick="location.href='index.php?page=daftar-rujukan'">Kelola</button>
        </div>
        <div class="feature-item">
          <i class="fas fa-calendar-alt"></i>
          <h4>Kelola Jadwal</h4>
          <button onclick="location.href='index.php?page=manage-jadwal'">Kelola</button>
        </div>
        <div class="feature-item">
          <i class="fas fa-file-medical-alt"></i>
          <h4>Laporan Harian</h4>
          <button onclick="generateReport()">Buat Laporan</button>
        </div>
      </div>
    </section>
  </div>

  <script>
    // Chart for patient visits
    const visitCtx = document.getElementById('visitChart').getContext('2d');
    new Chart(visitCtx, {
      type: 'line',
      data: {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        datasets: [{
          label: 'Kunjungan Pasien',
          data: [12, 19, 8, 15, 22, 18, 8],
          borderColor: '#3498db',
          backgroundColor: 'rgba(52, 152, 219, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: '#f0f0f0'
            }
          },
          x: {
            grid: {
              display: false
            }
          }
        }
      }
    });

    // Chart for patient distribution
    const patientCtx = document.getElementById('patientChart').getContext('2d');
    new Chart(patientCtx, {
      type: 'doughnut',
      data: {
        labels: ['Pasien Umum', 'Pasien BPJS', 'Pasien Asuransi', 'Pasien Rujukan'],
        datasets: [{
          data: [35, 45, 15, 5],
          backgroundColor: ['#3498db', '#2ecc71', '#f39c12', '#e74c3c'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              padding: 20,
              usePointStyle: true
            }
          }
        }
      }
    });

    // Function to generate report
    function generateReport() {
      alert('Fitur laporan harian akan segera tersedia!');
    }

    // Auto-refresh data setiap 30 detik
    setInterval(function() {
      console.log('Refreshing dashboard data...');
      // Implementasi refresh data real-time
    }, 30000);
  </script>
</body>
</html>