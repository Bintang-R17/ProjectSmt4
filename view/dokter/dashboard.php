<?php
// Simulasi data jika tidak pakai koneksi database
$jadwal_hari_ini = 3;
$total_pasien = 45;
$rekam_medis_bulan_ini = 20;
$hasil_lab_baru = 7;
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Dokter</title>

  <!-- Styles -->
  <link rel="stylesheet" href="/projectsmt4/assets/css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <!-- Custom SPK Chart Styling -->
  <style>
    .chart-section .card h4,
    .chart-section .card ul,
    .chart-section .card .alert,
    .chart-section .card h6 {
      color: #222 !important;
    }

    .chart-section .card {
      background: #fff;
    }

    .chart-section .card .alert-info {
      background: #eaf6fb !important;
      color: #222 !important;
    }
  </style>
</head>

<body class="dokter">

  <!-- Sidebar -->
  <div class="sidebar dokter">
    <h2><i class="fas fa-user-md"></i> Menu</h2>
    <ul>
      <li><a href="#"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="index.php?page=list-pasien"><i class="fas fa-users"></i> Daftar Pasien</a></li>
      <li><a href="index.php?page=list-jadwal"><i class="fas fa-calendar-alt"></i> Jadwal Konsultasi</a></li>
      <li><a href="index.php?page=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">

    <!-- Header -->
    <header class="navbar navbar-dokter">
      <div class="welcome">
        <h1><i class="fas fa-stethoscope"></i> Dashboard</h1>
      </div>
      <div class="profile">
        <i class="fas fa-bell"></i>
        <div class="dropdown">
          <i class="fas fa-user-circle"></i> Dokter
          <div class="dropdown-content">
            <a href="#">Profil</a>
            <a href="#">Pengaturan</a>
            <a href="index.php?page=logout">Logout</a>
          </div>
        </div>
      </div>
    </header>

    <!-- Statistik -->
    <section class="stats">
      <div class="card blue">
        <h3><i class="fas fa-calendar-check"></i> Jadwal Hari Ini</h3>
        <p><?= $jadwal_hari_ini ?> Konsultasi</p>
      </div>
      <div class="card green">
        <h3><i class="fas fa-user-injured"></i> Total Pasien</h3>
        <p><?= $total_pasien ?> Pasien</p>
      </div>
      <div class="card yellow">
        <h3><i class="fas fa-file-medical"></i> Rekam Medis Bulan Ini</h3>
        <p><?= $rekam_medis_bulan_ini ?> Entry</p>
      </div>
    </section>

    <!-- Grafik Statistik & SPK: Semua dalam 1 Card -->
    <section class="chart-section my-4">
      <div class="card p-4">
        <h4 class="mb-3"><i class="fas fa-chart-bar"></i> Statistik & SPK Dokter</h4>
        <!-- Grafik Bar -->
        <div style="height:220px; margin-bottom:32px;">
          <canvas id="dokterChart" style="max-height:200px;"></canvas>
        </div>
        <!-- Grafik Donut -->
        <div style="height:160px; margin-bottom:32px;">
          <canvas id="spkChart" style="max-height:140px;"></canvas>
        </div>
        <div class="mt-2 mb-4">
          <div class="alert alert-info mt-2 p-2 small">
            <i class="fas fa-lightbulb "></i> Rekomendasi: Fokus pada <b>Jadwal Padat</b> dan <b>Pasien Banyak</b> untuk pelayanan optimal!
          </div> br
        </div>
        <!-- Grafik Line -->
        <div class="mt-2">
          <h6 class="fw-bold mb-2">Prediksi Beban Kerja Mingguan</h6> 
          <p class="small mb-0">Grafik ini memproyeksikan tren beban kerja dokter berdasarkan data simulasi minggu ini.</p>
        </div>
        <div style="height:160px; margin-bottom:16px;">
          <canvas id="spkLineChart" style="max-height:140px;"></canvas>
        </div>
      </div>
    </section>

  </div> <!-- end main-content -->

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Script Chart -->
  <script>
    // --- LOGIKA SPK FRONTEND ---
    // Batasan logika SPK
    const BATAS_PADAT = 5; // >5 konsultasi = padat
    const BATAS_BANYAK = 30; // >30 pasien = banyak
    const BATAS_REKAM_TINGGI = 15; // >15 entry = tinggi

    // Tentukan status SPK
    let statusPadat = <?= $jadwal_hari_ini ?> > BATAS_PADAT ? 'Padat' : 'Normal';
    let statusBanyak = <?= $total_pasien ?> > BATAS_BANYAK ? 'Banyak' : 'Sedang';
    let statusRekam = <?= $rekam_medis_bulan_ini ?> > BATAS_REKAM_TINGGI ? 'Tinggi' : 'Rendah';

    // Chart: Dokter Statistik
    const dokterChart = new Chart(document.getElementById('dokterChart').getContext('2d'), {
      type: 'bar',
      data: {
        labels: ['Jadwal Hari Ini', 'Total Pasien', 'Rekam Medis Bulan Ini'],
        datasets: [{
          label: 'Jumlah',
          data: [<?= $jadwal_hari_ini ?>, <?= $total_pasien ?>, <?= $rekam_medis_bulan_ini ?>],
          backgroundColor: [
            statusPadat === 'Padat' ? '#ef4444' : '#3b82f6',
            statusBanyak === 'Banyak' ? '#f59e42' : '#22c55e',
            statusRekam === 'Tinggi' ? '#facc15' : '#10b981'
          ],
          borderRadius: 8,
          maxBarThickness: 40
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
      }
    });

    // Chart: SPK Donut
    const total = <?= $jadwal_hari_ini ?> + <?= $total_pasien ?> + <?= $rekam_medis_bulan_ini ?>;
    const spkChart = new Chart(document.getElementById('spkChart').getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: [
          `Jadwal ${statusPadat}`,
          `Pasien ${statusBanyak}`,
          `Rekam Medis ${statusRekam}`
        ],
        datasets: [{
          data: [
            Math.round(<?= $jadwal_hari_ini ?> / total * 100),
            Math.round(<?= $total_pasien ?> / total * 100),
            Math.round(<?= $rekam_medis_bulan_ini ?> / total * 100)
          ],
          backgroundColor: [
            statusPadat === 'Padat' ? '#ef4444' : '#3b82f6',
            statusBanyak === 'Banyak' ? '#f59e42' : '#22c55e',
            statusRekam === 'Tinggi' ? '#facc15' : '#10b981'
          ]
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom' },
          tooltip: {
            callbacks: {
              label: context => `${context.label}: ${context.parsed}%`
            }
          }
        }
      }
    });

    // Chart: SPK Line (Prediksi Mingguan)
    const hariIni = new Date().getDay();
    const hariIndex = hariIni === 0 ? 6 : hariIni - 1;
    // Simulasi prediksi: jika padat, tren naik, jika normal tren datar
    let base = statusPadat === 'Padat' ? 4 : 2;
    let trend = statusPadat === 'Padat' ? [base, base+1, base+2, base+3, base+2, base+1, base] : [base, base, base+1, base, base, base, base];
    const spkLineChart = new Chart(document.getElementById('spkLineChart').getContext('2d'), {
      type: 'line',
      data: {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        datasets: [{
          label: 'Prediksi Konsultasi',
          data: trend,
          borderColor: '#3b82f6',
          backgroundColor: 'rgba(59,130,246,0.1)',
          tension: 0.4,
          pointRadius: Array(7).fill(4).map((v,i)=>i===hariIndex?7:v),
          pointBackgroundColor: Array(7).fill('#3b82f6').map((v,i)=>i===hariIndex?'#ef4444':v)
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: context => {
                let label = `Prediksi: ${context.parsed.y} konsultasi`;
                if (context.dataIndex === hariIndex) label += ' (Hari Ini)';
                return label;
              }
            }
          }
        },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
      }
    });
  </script>
</body>
</html>
