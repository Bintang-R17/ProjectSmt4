<?php
$antrian_hari_ini = 8;
$pasien_baru = 5;
$jumlah_rujukan = 2;
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Petugas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="/../ProjectSmt4/assets/css/dashboard.css">
  <link rel="stylesheet" href="/../ProjectSmt4/assets/css/petugas.css">
</head>

<!-- SIDEBAR -->

<body class="petugas">
  <div class="sidebar petugas">
    <h2><i class=""></i> Dashboard Petugas</h2>
    <ul>
      <li><a href="index.php?page=dashboard-petugas"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="index.php?page=list-pasien-petugas"><i class="fas fa-users"></i> Data Pasien</a></li>
      <li><a href="index.php?page=list-jadwal-petugas"><i class="fas fa-calendar-alt"></i> Riwayat Penjadwalan</a></li>
      <li><a href="index.php?page=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header class="navbar navbar-admin">
      <div class="welcome">
        <h1>Dashboard Petugas</h1>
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

    <!-- Status Bar -->
    <!-- <div class="status-bar">
      <span class="online">System Online</span>
      <span class="active">All Services Active</span>
    </div> -->

    <!-- Statistik -->
    <section class="stats">
      <div class="card blue">
        <h3><i class="fas fa-clipboard-list"></i> Antrian Hari Ini</h3>
        <p><?= $antrian_hari_ini ?> Pasien</p>
      </div>
      <div class="card green">
        <h3><i class="fas fa-user-plus"></i> Pasien Baru</h3>
        <p><?= $pasien_baru ?> Terdaftar</p>
      </div>
      <div class="card yellow">
        <h3><i class="fas fa-paper-plane"></i> Rujukan</h3>
        <p><?= $jumlah_rujukan ?> Dikirim</p>
      </div>
    </section>

    <!-- Visualisasi Statistik Modern -->
    <section class="chart-section my-4">
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="card p-4 h-100">
            <h4 class="mb-3"><i class="fas fa-chart-bar"></i> Grafik Statistik Hari Ini</h4>
            <div style="height:280px;">
              <canvas id="dashboardChart" style="max-height:260px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="card p-4 h-100 d-flex flex-column justify-content-between">
            <h4 class="mb-3"><i class="fas fa-chart-pie"></i> Visualisasi SPK</h4>
            <div style="height:180px;">
              <canvas id="spkChart" style="max-height:160px;"></canvas>
            </div>
            <div class="mt-3">
              <h6 class="fw-bold mb-2">Sistem Pendukung Keputusan</h6>
              <ul class="small mb-0">
                <li>Prioritas Tinggi: Segera proses pasien dengan kebutuhan mendesak.</li>
                <li>Prioritas Sedang: Pantau dan proses sesuai urutan.</li>
                <li>Prioritas Rendah: Proses setelah prioritas lain selesai.</li>
              </ul>
              <div class="alert alert-info mt-2 p-2 small">
                <i class="fas fa-lightbulb"></i> Rekomendasi: Fokus pada <b>Prioritas Tinggi</b> untuk efisiensi layanan!
              </div>
            </div>
          </div>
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
        <!-- <div class="feature-item">
          <i class="fas fa-user-md"></i>
          <h4>Hubungi Dokter</h4>
          <button onclick="location.href='hubungi_dokter.php'">Hubungi</button>
        </div> -->
        <div class="feature-item">
          <i class="fas fa-calendar-alt"></i>
          <h4>Kelola Jadwal</h4>
          <button onclick="location.href='index.php?page=manage-jadwal'">Kelola</button>
        </div>
      </div>
    </section>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Data dummy untuk chart utama
    const chartLabels = ['Antrian Hari Ini', 'Pasien Baru', 'Rujukan'];
    const chartData = [<?= $antrian_hari_ini ?>, <?= $pasien_baru ?>, <?= $jumlah_rujukan ?>];
    const chartColors = ['#3b82f6', '#22c55e', '#facc15'];

    const ctx = document.getElementById('dashboardChart').getContext('2d');
    const dashboardChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: chartLabels,
        datasets: [{
          label: 'Jumlah',
          data: chartData,
          backgroundColor: chartColors,
          borderRadius: 8,
          borderWidth: 1,
          maxBarThickness: 40
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          title: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1 }
          }
        }
      }
    });

    // Data dummy SPK (misal: hasil perhitungan SPK untuk prioritas pasien)
    const spkLabels = ['Prioritas Tinggi', 'Prioritas Sedang', 'Prioritas Rendah'];
    const total = <?= $antrian_hari_ini ?> + <?= $pasien_baru ?> + <?= $jumlah_rujukan ?>;
    const spkData = [
      Math.round(<?= $antrian_hari_ini ?> / total * 100),
      Math.round(<?= $pasien_baru ?> / total * 100),
      Math.round(<?= $jumlah_rujukan ?> / total * 100)
    ];
    const spkColors = ['#ef4444', '#f59e42', '#10b981'];

    const spkCtx = document.getElementById('spkChart').getContext('2d');
    const spkChart = new Chart(spkCtx, {
      type: 'doughnut',
      data: {
        labels: spkLabels,
        datasets: [{
          data: spkData,
          backgroundColor: spkColors,
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom' },
          tooltip: {
            callbacks: {
              label: function(context) {
                return context.label + ': ' + context.parsed + '%';
              }
            }
          }
        }
      }
    });
  </script>
</body>

</html>