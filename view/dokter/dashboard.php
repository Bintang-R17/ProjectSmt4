<?php include __DIR__ . '/../partials/layout.php' ?>

<!-- Custom CSS untuk Dashboard -->
<style>
/* Perbaikan Layout Stats Cards */
.stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stats .card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stats .card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

/* Perbaikan Chart Section */
.chart-section {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.row-chart {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
  gap: 25px;
}

.chart-container {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
  border: 1px solid #f0f0f0;
  transition: box-shadow 0.3s ease;
}

.chart-container:hover {
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.chart-container h3 {
  margin: 0 0 8px 0;
  color: #374151;
  font-size: 1.25rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.chart-container p {
  margin: 0 0 20px 0;
  color: #6b7280;
  font-size: 0.9rem;
}

.chart-wrapper {
  position: relative;
  height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.full-width-chart {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
  border: 1px solid #f0f0f0;
}

.full-width-chart h3 {
  margin: 0 0 8px 0;
  color: #374151;
  font-size: 1.25rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.full-width-chart p {
  margin: 0 0 20px 0;
  color: #6b7280;
  font-size: 0.9rem;
}

.full-width-chart .chart-wrapper {
  height: 350px;
}

/* Activity Feed */
.activity-section {
  margin-top: 30px;
}

.activity-grid {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 25px;
  margin-top: 20px;
}

.activity-list {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
  border: 1px solid #f0f0f0;
  max-height: 400px;
  overflow-y: auto;
}

.activity-item {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 15px 0;
  border-bottom: 1px solid #f3f4f6;
}

.activity-item:last-child {
  border-bottom: none;
}

.activity-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
}

.activity-icon.consult {
  background: rgba(59, 130, 246, 0.1);
  color: #3b82f6;
}

.activity-icon.patient {
  background: rgba(34, 197, 94, 0.1);
  color: #22c55e;
}

.activity-icon.record {
  background: rgba(250, 204, 21, 0.1);
  color: #facc15;
}

.activity-content h4 {
  margin: 0 0 4px 0;
  font-size: 0.95rem;
  color: #374151;
}

.activity-content p {
  margin: 0;
  font-size: 0.85rem;
  color: #6b7280;
}

.quick-stats {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
  border: 1px solid #f0f0f0;
}

.quick-stat-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #f3f4f6;
}

.quick-stat-item:last-child {
  border-bottom: none;
}

.quick-stat-item span:first-child {
  color: #6b7280;
  font-size: 0.9rem;
}

.quick-stat-item span:last-child {
  font-weight: 600;
  color: #374151;
}

/* Responsive Design */
@media (max-width: 768px) {
  .row-chart {
    grid-template-columns: 1fr;
  }
  
  .activity-grid {
    grid-template-columns: 1fr;
  }
  
  .stats {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 480px) {
  .chart-container, .full-width-chart {
    padding: 15px;
  }
  
  .chart-wrapper {
    height: 250px;
  }
  
  .full-width-chart .chart-wrapper {
    height: 300px;
  }
}
</style>

  <!-- Main Content -->
  <div class="main-content">
    <div class="container-page">

      <!-- Header -->
      <div class="navbar navbar-admin p-4">
        <div class="welcome">
          <h1><i class=""></i> Dashboard</h1>
          <p class="text-muted">Statistik dan aktivitas dokter hari ini</p>
        </div>
      </div>

      <!-- Statistik Ringkas -->
      <section class="stats">
        <div class="card yellow">
          <h3><i class="fas fa-calendar-check"></i> Jadwal Hari Ini</h3>
          <p><?= $jadwal_hari_ini ?> Konsultasi</p>
        </div>
        <div class="card yellow">
          <h3><i class="fas fa-user-injured"></i> Total Pasien</h3>
          <p><?= $total_pasien ?> Pasien</p>
        </div>
        <div class="card yellow">
          <h3><i class="fas fa-file-medical"></i> Rekam Medis Bulan Ini</h3>
          <p><?= $rekam_medis_bulan_ini ?> Entry</p>
        </div>
      </section>

      <!-- Grafik -->
      <section class="chart-section">
        <div class="row-chart">
          <!-- Bar Chart -->
          <div class="chart-container">
            <h3><i class="fas fa-chart-bar"></i> Statistik Konsultasi</h3>
            <p>Jumlah konsultasi, pasien, dan rekam medis terbaru</p>
            <div class="chart-wrapper">
              <canvas id="dokterChart"></canvas>
            </div>
          </div>

          <!-- Doughnut Chart -->
          <!-- <div class="chart-container">
            <h3><i class="fas fa-chart-pie"></i> Komposisi Data</h3>
            <p>Distribusi data konsultasi, pasien, dan rekam medis</p>
            <div class="chart-wrapper">
              <canvas id="spkChart"></canvas>
            </div>
          </div> -->
          <div class="full-width-chart">
            <h3><i class="fas fa-chart-line"></i> Prediksi Beban Kerja Mingguan</h3>
            <p>Grafik proyeksi beban konsultasi berdasarkan tren</p>
            <div class="chart-wrapper">
              <canvas id="spkLineChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Line Chart -->
      </section>

    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const batasPadat = 5;
    const batasPasien = 30;
    const batasRekam = 15;

    const statusPadat = <?= $jadwal_hari_ini ?> > batasPadat ? 'Padat' : 'Normal';
    const statusPasien = <?= $total_pasien ?> > batasPasien ? 'Banyak' : 'Sedang';
    const statusRekam = <?= $rekam_medis_bulan_ini ?> > batasRekam ? 'Tinggi' : 'Rendah';

    // Bar Chart
    new Chart(document.getElementById('dokterChart').getContext('2d'), {
      type: 'bar',
      data: {
        labels: ['Total Pasien','Jadwal Hari Ini', 'Pasien Rujuk'],
        datasets: [{
          label: 'Jumlah',
          data: [<?= $jadwal_hari_ini ?>, <?= $total_pasien ?>, <?= $rekam_medis_bulan_ini ?>],
          backgroundColor: [
            statusPadat === 'Padat' ? '#ef4444' : '#3b82f6',
            statusPasien === 'Banyak' ? '#f59e42' : '#22c55e',
            statusRekam === 'Tinggi' ? '#facc15' : '#10b981'
          ],
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
      }
    });

    // Doughnut Chart
    // new Chart(document.getElementById('spkChart').getContext('2d'), {
    //   type: 'doughnut',
    //   data: {
    //     labels: [
    //       `Kinerja Petugas ${statusPadat}`,
    //       `Kinerja Sistem ${statusPasien}`,
    //       `Kinerja Dokter ${statusRekam}`
    //     ],
    //     datasets: [{
    //       data: [
    //         Math.round(<?= $jadwal_hari_ini ?> / <?= $total ?> * 100),
    //         Math.round(<?= $total_pasien ?> / <?= $total ?> * 100),
    //         Math.round(<?= $rekam_medis_bulan_ini ?> / <?= $total ?> * 100)
    //       ],
    //       backgroundColor: ['#3b82f6', '#22c55e', '#facc15'],
    //       borderWidth: 0,
    //       cutout: '65%'
    //     }]
    //   },
    //   options: {
    //     responsive: true,
    //     maintainAspectRatio: false,
    //     plugins: {
    //       legend: { position: 'bottom' },
    //       tooltip: {
    //         callbacks: {
    //           label: ctx => `${ctx.label}: ${ctx.parsed}%`
    //         }
    //       }
    //     }
    //   }
    // });

    // Line Chart
    const hariIni = new Date().getDay();
    const hariIndex = hariIni === 0 ? 6 : hariIni - 1;
    const trend = statusPadat === 'Padat' ? [4, 5, 6, 7, 6, 5, 4] : [2, 2, 3, 2, 2, 2, 2];

    new Chart(document.getElementById('spkLineChart').getContext('2d'), {
      type: 'line',
      data: {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        datasets: [{
          label: 'Prediksi Konsultasi',
          data: trend,
          borderColor: '#3b82f6',
          backgroundColor: 'rgba(59,130,246,0.1)',
          tension: 0.4,
          fill: true,
          pointRadius: Array(7).fill(6).map((v, i) => i === hariIndex ? 8 : v),
          pointBackgroundColor: Array(7).fill('#3b82f6').map((v, i) => i === hariIndex ? '#ef4444' : v),
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: ctx => `Prediksi: ${ctx.parsed.y} konsultasi${ctx.dataIndex === hariIndex ? ' (Hari Ini)' : ''}`
            }
          }
        },
        scales: { 
          y: { 
            beginAtZero: true, 
            ticks: { stepSize: 1 },
            grid: { color: 'rgba(0,0,0,0.1)' }
          },
          x: {
            grid: { display: false }
          }
        }
      }
    });

    // Progress Chart
    new Chart(document.getElementById('progressChart').getContext('2d'), {
      type: 'radar',
      data: {
        labels: ['Konsultasi', 'Pasien Baru', 'Rekam Medis', 'Follow Up', 'Diagnosis', 'Treatment'],
        datasets: [{
          label: 'Target',
          data: [80, 70, 90, 60, 85, 75],
          borderColor: 'rgba(59, 130, 246, 0.3)',
          backgroundColor: 'rgba(59, 130, 246, 0.1)',
          pointBackgroundColor: 'rgba(59, 130, 246, 0.3)',
          pointBorderColor: '#3b82f6',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: '#3b82f6'
        }, {
          label: 'Pencapaian',
          data: [
            Math.min(<?= $jadwal_hari_ini ?> * 10, 100),
            Math.min(<?= $total_pasien ?> * 2, 100),
            Math.min(<?= $rekam_medis_bulan_ini ?> * 5, 100),
            Math.min(<?= $jadwal_hari_ini ?> * 8, 100),
            Math.min(<?= $rekam_medis_bulan_ini ?> * 6, 100),
            Math.min(<?= $total_pasien ?> * 3, 100)
          ],
          borderColor: '#22c55e',
          backgroundColor: 'rgba(34, 197, 94, 0.2)',
          pointBackgroundColor: '#22c55e',
          pointBorderColor: '#fff',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: '#22c55e'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        elements: {
          line: {
            borderWidth: 3
          }
        },
        scales: {
          r: {
            angleLines: {
              display: false
            },
            suggestedMin: 0,
            suggestedMax: 100,
            grid: {
              color: 'rgba(0,0,0,0.1)'
            },
            pointLabels: {
              color: '#374151',
              font: {
                size: 12
              }
            },
            ticks: {
              display: false
            }
          }
        },
        plugins: {
          legend: {
            position: 'bottom'
          }
        }
      }
    });
  </script>