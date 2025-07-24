<?php
$antrian_hari_ini = 8;
$pasien_baru = 5;
$jumlah_rujukan = 2;
?>

<?php include __DIR__ . '/../partials/layout.php' ?>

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

  <!-- Statistik Utama -->
  <section class="stats">
    <div class="card blue">
      <h3><i class="fas fa-clipboard-list"></i> Pasien Hari Ini</h3>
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

  <!-- Statistik Kesehatan -->
  <section class="statistik-lain mt-5">
    <h2 class="mb-4"><i class="fas fa-chart-bar me-2 text-danger"></i> Data Klinik</h2>
    <div class="row">
      <!-- Performance Cards -->
      <div class="col-md-6 mb-4">
        <div class="performance-cards-grid">
          <div class="performance-card">
            <div class="performance-icon">
              <i class="fas fa-stopwatch"></i>
            </div>
            <div class="performance-content">
              <h6>Rata-rata Pemeriksaan</h6>
              <div class="performance-value">17.6 <span>Menit</span></div>
              <div class="performance-trend up">
                <i class="fas fa-arrow-up"></i> 2.1 min lebih cepat
              </div>
            </div>
          </div>
          
          <div class="performance-card">
            <div class="performance-icon waiting">
              <i class="fas fa-clock"></i>
            </div>
            <div class="performance-content">
              <h6>Waktu Tunggu</h6>
              <div class="performance-value">8.3 <span>Menit</span></div>
              <div class="performance-trend down">
                <i class="fas fa-arrow-down"></i> 1.5 min berkurang
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Chart: Distribusi Waktu Kunjungan -->
      <div class="col-md-6 mb-4">
        <div class="chart-container">
          <h5 class="chart-title"><i class="fas fa-clock"></i> Distribusi Waktu Kunjungan</h5>
          <canvas id="waktuKunjunganChart"></canvas>
        </div>
      </div>

      <!-- Chart: Jumlah Kasus Penyakit -->
      <div class="col-md-6 mb-4">
        <div class="chart-container">
          <h5 class="chart-title"><i class="fas fa-virus"></i> Jumlah Kasus Penyakit</h5>
          <canvas id="penyakitChart"></canvas>
        </div>
      </div>

      <!-- Chart: Tren Pasien Bulanan -->
      <div class="col-md-6 mb-4">
        <div class="chart-container">
          <h5 class="chart-title"><i class="fas fa-calendar-alt"></i> Tren Pasien Bulanan</h5>
          <canvas id="trenBulananChart"></canvas>
        </div>
      </div>

      <!-- Chart: Pasien per Minggu -->
      <div class="col-md-6 mb-4">
        <div class="chart-container">
          <h5 class="chart-title"><i class="fas fa-chart-line"></i> Pasien per Minggu</h5>
          <canvas id="pasienMingguanChart"></canvas>
        </div>
      </div>

      <!-- Chart: Pemeriksaan per Dokter -->
      <div class="col-md-6 mb-4">
        <div class="chart-container">
          <h5 class="chart-title"><i class="fas fa-user-md"></i> Pemeriksaan per Dokter</h5>
          <canvas id="dokterChart"></canvas>
        </div>
      </div>
    </div>
  </section>

  <!-- Sistem Pendukung Keputusan -->
  <section class="spk-section my-4">
    <h2 class="mb-4"><i class="fas fa-brain me-2 text-primary"></i> Sistem Pendukung Keputusan</h2>
    <div class="row g-4">
      <!-- Chart: Prediksi Beban Kerja -->
      <div class="col-lg-6">
        <div class="chart-container">
          <h5 class="chart-title"><i class="fas fa-chart-line"></i> Prediksi Beban Kerja</h5>
          <canvas id="bebanKerjaChart"></canvas>
          <div class="alert alert-info mt-2 p-2 small">
            <i class="fas fa-lightbulb"></i> 
            <strong>Rekomendasi:</strong> Siapkan tambahan petugas pada jam 10:00-14:00
          </div>
        </div>
      </div>

      <!-- Chart: Alokasi Dokter Mingguan -->
      <div class="col-lg-6">
        <div class="chart-container">
          <h5 class="chart-title"><i class="fas fa-user-md"></i> Alokasi Dokter Mingguan</h5>
          <canvas id="alokasiDokterChart"></canvas>
          <div class="doctor-status mt-3">
            <div class="status-item">
              <span class="status-dot available"></span>
              <span>dr. Bintang (Tersedia)</span>
            </div>
            <div class="status-item">
              <span class="status-dot busy"></span>
              <span>dr. Ali (Sibuk - 3 pasien)</span>
            </div>
            <div class="status-item">
              <span class="status-dot available"></span>
              <span>dr. Sarah (Tersedia)</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Chart: Status Pasien -->
      <div class="col-lg-6">
        <div class="chart-container">
          <h5 class="chart-title"><i class="fas fa-user-check"></i> Status Pasien</h5>
          <canvas id="statusPasienChart"></canvas>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- CDN Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Konfigurasi global untuk Chart.js
  Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
  Chart.defaults.plugins.legend.labels.usePointStyle = true;
  Chart.defaults.elements.arc.borderWidth = 0;

  // Chart 1: Line - Prediksi Beban Kerja
  new Chart(document.getElementById('bebanKerjaChart'), {
    type: 'line',
    data: {
      labels: ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00'],
      datasets: [
        {
          label: 'Beban Aktual',
          data: [2, 6, 12, 8, 4, 2],
          borderColor: '#3b82f6',
          backgroundColor: 'rgba(59, 130, 246, 0.1)',
          fill: true,
          tension: 0.4
        },
        {
          label: 'Prediksi',
          data: [3, 8, 15, 10, 5, 3],
          borderColor: '#f59e0b',
          borderDash: [5, 5],
          fill: false,
          tension: 0.4
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'top' }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

  // Chart 2: Bar - Alokasi Dokter
  new Chart(document.getElementById('alokasiDokterChart'), {
    type: 'bar',
    data: {
      labels: ['dr. Bintang', 'dr. Ali', 'dr. Sarah', 'dr. Lina'],
      datasets: [{
        label: 'Pasien Ditangani',
        data: [5, 3, 4, 2],
        backgroundColor: ['#22c55e', '#ef4444', '#22c55e', '#f59e0b'],
        borderRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: { beginAtZero: true, max: 8 }
      }
    }
  });

  // Chart 3: Bar - Penyakit
  new Chart(document.getElementById('penyakitChart'), {
    type: 'bar',
    data: {
      labels: ['Demam', 'Flu', 'Pusing', 'Maag', 'Covid'],
      datasets: [{
        label: 'Jumlah Pasien',
        data: [12, 18, 9, 7, 5],
        backgroundColor: [
          'rgba(255, 99, 132, 0.8)',
          'rgba(54, 162, 235, 0.8)',
          'rgba(255, 206, 86, 0.8)',
          'rgba(75, 192, 192, 0.8)',
          'rgba(153, 102, 255, 0.8)'
        ],
        borderRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

  // Chart 4: Line - Pasien Mingguan
  new Chart(document.getElementById('pasienMingguanChart'), {
    type: 'line',
    data: {
      labels: ['Minggu ke-1', 'Minggu ke-2', 'Minggu ke-3', 'Minggu ke-4'],
      datasets: [{
        label: 'Jumlah Pasien',
        data: [10, 15, 8, 12],
        borderColor: '#22c55e',
        backgroundColor: 'rgba(34, 197, 94, 0.1)',
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#22c55e',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

  // Chart 5: Pie - Jumlah Pemeriksaan per Dokter
  new Chart(document.getElementById('dokterChart'), {
    type: 'pie',
    data: {
      labels: ['dr. Bintang', 'dr. Ali', 'dr. Sarah', 'dr. Lina'],
      datasets: [{
        data: [20, 25, 15, 10],
        backgroundColor: [
          'rgba(255, 99, 132, 0.8)',
          'rgba(54, 162, 235, 0.8)',
          'rgba(255, 206, 86, 0.8)',
          'rgba(75, 192, 192, 0.8)'
        ],
        hoverOffset: 4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });

  // Chart 6: Polar Area - Distribusi Waktu Kunjungan
  new Chart(document.getElementById('waktuKunjunganChart'), {
    type: 'polarArea',
    data: {
      labels: ['Pagi (07-10)', 'Siang (10-13)', 'Sore (13-16)', 'Malam (16-19)'],
      datasets: [{
        data: [25, 35, 20, 15],
        backgroundColor: [
          'rgba(255, 159, 64, 0.8)',
          'rgba(75, 192, 192, 0.8)',
          'rgba(153, 102, 255, 0.8)',
          'rgba(255, 99, 132, 0.8)'
        ]
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });

  // Chart 7: Area - Tren Pasien Bulanan
  new Chart(document.getElementById('trenBulananChart'), {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: 'Total Pasien',
        data: [120, 145, 135, 160, 175, 190],
        borderColor: '#8b5cf6',
        backgroundColor: 'rgba(139, 92, 246, 0.1)',
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#8b5cf6',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

  // Chart 8: Doughnut - Status Pasien
  new Chart(document.getElementById('statusPasienChart'), {
    type: 'doughnut',
    data: {
      labels: ['Sembuh', 'Dalam Perawatan', 'Rujukan', 'Kontrol Ulang'],
      datasets: [{
        data: [45, 20, 15, 20],
        backgroundColor: [
          '#10b981',
          '#f59e0b',
          '#ef4444',
          '#3b82f6'
        ],
        hoverOffset: 6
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
</script>
<style>
/* CSS untuk visualisasi yang diperbaiki */
.chart-container {
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  height: 320px;
  display: flex;
  flex-direction: column;
  position: relative;
}

.chart-container canvas {
  flex: 1;
  max-height: 250px !important;
  width: 100% !important;
}

.chart-title {
  color: #2d3748;
  font-weight: 600;
  margin-bottom: 15px;
  font-size: 1.1rem;
  border-bottom: 2px solid #e2e8f0;
  padding-bottom: 8px;
}

.chart-wrapper {
  height: 280px;
  position: relative;
}

.chart-wrapper canvas {
  max-height: 260px !important;
  width: 100% !important;
}

.additional-stats {
  margin: 30px 0;
}

.additional-stats .chart-container:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* SPK Section Styling */
.spk-section {
  background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
  border-radius: 15px;
  padding: 25px;
  margin: 30px 0;
}

.priority-legend {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.priority-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.85rem;
}

.priority-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
}

.priority-high { background: #ef4444; }
.priority-medium { background: #f59e0b; }
.priority-low { background: #22c55e; }

.doctor-status {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.status-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.85rem;
}

.status-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
}

.status-dot.available { background: #22c55e; }
.status-dot.busy { background: #ef4444; }

.efficiency-metrics {
  background: #f8fafc;
  padding: 15px;
  border-radius: 8px;
  margin-top: 15px;
}

.metric-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
  font-size: 0.9rem;
}

.metric-label {
  color: #64748b;
}

.metric-value {
  font-weight: 600;
  color: #1e293b;
}

.metric-value.success {
  color: #22c55e;
}

.recommendations {
  display: flex;
  flex-direction: column;
  gap: 12px;
  height: 100%;
  justify-content: space-around;
}

.recommendation-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 12px;
  border-radius: 8px;
  border-left: 4px solid;
}

.recommendation-item.urgent {
  background: rgba(239, 68, 68, 0.1);
  border-left-color: #ef4444;
}

.recommendation-item.warning {
  background: rgba(245, 158, 11, 0.1);
  border-left-color: #f59e0b;
}

.recommendation-item.info {
  background: rgba(59, 130, 246, 0.1);
  border-left-color: #3b82f6;
}

.rec-icon {
  margin-top: 2px;
}

.rec-icon i {
  font-size: 16px;
}

.urgent .rec-icon i { color: #ef4444; }
.warning .rec-icon i { color: #f59e0b; }
.info .rec-icon i { color: #3b82f6; }

.rec-content h6 {
  margin: 0 0 4px 0;
  font-size: 0.9rem;
  font-weight: 600;
  color: #1e293b;
}

.rec-content p {
  margin: 0;
  font-size: 0.8rem;
  color: #64748b;
  line-height: 1.4;
}

/* Performance Cards Styling */
.performance-cards-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
  height: 100%;
}

.performance-card {
  background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  border: 1px solid #e2e8f0;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.performance-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.performance-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #3b82f6, #1d4ed8);
}

.performance-card .performance-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  color: white;
  border-radius: 10px;
  margin-bottom: 12px;
  font-size: 18px;
}

.performance-card .performance-icon.waiting {
  background: linear-gradient(135deg, #f59e0b, #d97706);
}

.performance-card h6 {
  color: #64748b;
  font-size: 0.8rem;
  font-weight: 600;
  margin: 0 0 8px 0;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.performance-value {
  font-size: 1.8rem;
  font-weight: 700;
  color: #1e293b;
  line-height: 1;
  margin-bottom: 8px;
}

.performance-value span {
  font-size: 1rem;
  color: #64748b;
  font-weight: 500;
}

.performance-trend {
  font-size: 0.75rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 4px;
}

.performance-trend.up {
  color: #059669;
}

.performance-trend.down {
  color: #dc2626;
}

.performance-trend i {
  font-size: 0.7rem;
}

/* Responsif untuk chart container */
@media (max-width: 768px) {
  .chart-container {
    height: 280px;
    padding: 15px;
  }
  
  .chart-container canvas {
    max-height: 200px !important;
  }
  
  .chart-title {
    font-size: 1rem;
  }
  
  .performance-cards-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  
  .performance-card {
    padding: 15px;
  }
  
  .performance-value {
    font-size: 1.5rem;
  }
  
  .spk-section {
    padding: 20px 15px;
  }
  
  .recommendations {
    gap: 8px;
  }
  
  .recommendation-item {
    padding: 10px;
  }
}
</style>