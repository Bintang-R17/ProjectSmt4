<?php
$jadwal_konsultasi = 2;
$rekam_medis_saya = 5;
$hasil_lab_saya = 1;
?>

  <?php include __DIR__ . '/../partials/layout.php' ?>

  <div class="main-content">
    <header class="navbar navbar-pasien">
      <div class="welcome">
        <h1>Dashboard</h1>
      </div>
      <div class="profile">
        <i class="fas fa-bell"></i>
        <div class="dropdown">
          <i class="fas fa-user-circle"></i> Pasien
          <div class="dropdown-content">
            <a href="#">Profil</a>
            <a href="#">Pengaturan</a>
            <a href="index.php?page=logout">Logout</a>
          </div>
        </div>
      </div>
    </header>

    <section class="stats">
      <div class="card yellow">
        <h3><i class="fas fa-calendar-check"></i> Jadwal Konsultasi</h3>
        <p><?= $jadwal_konsultasi ?> Konsultasi</p>
      </div>
      <div class="card yellow">
        <h3><i class="fas fa-file-medical"></i> Rekam Medis</h3>
        <p><?= $rekam_medis_saya ?> Data</p>
      </div>
      <div class="card yellow">
        <h3><i class="fas fa-vials"></i> Hasil Lab</h3>
        <p><?= $hasil_lab_saya ?> Baru</p>
      </div>
    </section>

    <section class="features">
      <h2><i class="fas fa-tools"></i> Menu Pasien</h2>
      <div class="feature-grid">
        <div class="button-group">
          <button class="tool-btn blue">
            <i class="fas fa-edit"></i> Perbarui Profil
          </button>
          <button class="tool-btn green">
            <i class="fas fa-envelope-open-text"></i> Kirim Pesan
          </button>
          <button class="tool-btn yellow">
            <i class="fas fa-file-pdf"></i> Cetak Rekam Medis
          </button>
        </div>
      </div>
    </section>

    <div class="dashboard-grid">
      <section class="health-progress">
        <h2><i class="fas fa-chart-line"></i> Progress Kesehatan</h2>
        <div class="chart-container">
          <canvas id="healthChart"></canvas>
        </div>
      </section>

      <section class="health-summary">
        <div class="health-metrics">
          <div class="metric-item">
            <div class="metric-icon blood-pressure">
              <i class="fas fa-tint"></i>
            </div>
            <div class="metric-info">
              <span class="metric-label">Tekanan Darah</span>
              <span class="metric-value">126 mmHg</span>
              <span class="metric-status normal">Normal</span>
            </div>
          </div>
          <div class="metric-item">
            <div class="metric-icon weight">
              <i class="fas fa-weight"></i>
            </div>
            <div class="metric-info">
              <span class="metric-label">Berat Badan</span>
              <span class="metric-value">66 kg</span>
              <span class="metric-status improvement">Membaik</span>
            </div>
          </div>
          <div class="metric-item">
            <div class="metric-icon heart-rate">
              <i class="fas fa-heartbeat"></i>
            </div>
            <div class="metric-info">
              <span class="metric-label">Detak Jantung</span>
              <span class="metric-value">72 bpm</span>
              <span class="metric-status normal">Normal</span>
            </div>
          </div>
        </div>
      </section>

    </div>
  </div>

  <style>
  /* Layout Grid untuk Dashboard */
  .dashboard-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    grid-template-rows: auto auto;
    gap: 20px;
    margin-top: 20px;
  }

  .health-progress {
    grid-column: 1;
    grid-row: 1;
  }

  .health-summary {
    grid-column: 2;
    grid-row: 1;
  }

  .recent-activity {
    grid-column: 1;
    grid-row: 2;
  }

  .quick-actions {
    grid-column: 2;
    grid-row: 2;
  }

  /* Button Group Styling */
  .button-group {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
  }

  /* Chart Container */
  .chart-container {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-top: 15px;
  }

  /* Health Metrics Styling */
  .health-metrics {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 15px;
  }

  .metric-item {
    display: flex;
    align-items: center;
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }

  .metric-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 20px;
    color: white;
  }

  .metric-icon.blood-pressure { background: #e74c3c; }
  .metric-icon.weight { background: #3498db; }
  .metric-icon.heart-rate { background: #e67e22; }

  .metric-info {
    display: flex;
    flex-direction: column;
    flex: 1;
  }

  .metric-label {
    font-size: 14px;
    color: #666;
    margin-bottom: 5px;
  }

  .metric-value {
    font-size: 18px;
    font-weight: bold;
    color: #333;
    margin-bottom: 5px;
  }

  .metric-status {
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 15px;
    align-self: flex-start;
  }

  .metric-status.normal {
    background: #d4edda;
    color: #155724;
  }

  .metric-status.improvement {
    background: #cce5ff;
    color: #004085;
  }

  /* Activity List Styling */
  .activity-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 15px;
  }

  .activity-item {
    display: flex;
    align-items: center;
    background: white;
    padding: 12px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }

  .activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    color: white;
    font-size: 16px;
  }

  .activity-icon.consultation { background: #27ae60; }
  .activity-icon.lab { background: #f39c12; }
  .activity-icon.prescription { background: #8e44ad; }

  .activity-details {
    display: flex;
    flex-direction: column;
  }

  .activity-title {
    font-size: 14px;
    font-weight: 500;
    color: #333;
    margin-bottom: 3px;
  }

  .activity-date {
    font-size: 12px;
    color: #666;
  }

  /* Quick Actions Styling */
  .quick-action-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 15px;
  }

  .quick-action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 15px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
    color: white;
    font-size: 12px;
    min-height: 80px;
  }

  .quick-action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  .quick-action-btn.emergency { background: #e74c3c; }
  .quick-action-btn.appointment { background: #3498db; }
  .quick-action-btn.medicine { background: #2ecc71; }
  .quick-action-btn.report { background: #f39c12; }

  .quick-action-btn i {
    font-size: 24px;
    margin-bottom: 8px;
  }

  /* Responsive Design */
  @media (max-width: 1024px) {
    .dashboard-grid {
      grid-template-columns: 1fr;
      grid-template-rows: auto;
    }

    .health-progress,
    .health-summary,
    .recent-activity,
    .quick-actions {
      grid-column: 1;
      grid-row: auto;
    }
  }

  @media (max-width: 768px) {
    .button-group {
      flex-direction: column;
    }

    .quick-action-grid {
      grid-template-columns: 1fr;
    }

    .metric-item {
      flex-direction: column;
      text-align: center;
    }

    .metric-icon {
      margin-right: 0;
      margin-bottom: 10px;
    }
  }
  </style>

  <script>
     const ctx = document.getElementById('healthChart');
    const healthChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt'],
        datasets: [
          {
            label: 'Tekanan Darah (mmHg)',
            data: [120, 122, 125, 130, 128, 126],
            borderColor: '#e74c3c',
            backgroundColor: 'rgba(231, 76, 60, 0.1)',
            fill: false,
            tension: 0.4,
            pointBackgroundColor: '#e74c3c',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5
          },
          {
            label: 'Berat Badan (kg)',
            data: [70, 71, 69, 68, 67, 66],
            borderColor: '#3498db',
            backgroundColor: 'rgba(52, 152, 219, 0.1)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#3498db',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
            labels: {
              usePointStyle: true,
              padding: 20
            }
          }
        },
        scales: {
          y: {
            beginAtZero: false,
            grid: {
              color: 'rgba(0,0,0,0.1)'
            }
          },
          x: {
            grid: {
              color: 'rgba(0,0,0,0.1)'
            }
          }
        }
      }
    });

    document.addEventListener("DOMContentLoaded", function () {
    const labResults = Array.from(document.querySelectorAll(".lab-result"));
    const resultsPerPage = 5;
    const totalPages = Math.ceil(labResults.length / resultsPerPage);
    let currentPage = 1;

    function showPage(page) {
        const start = (page - 1) * resultsPerPage;
        const end = start + resultsPerPage;

        labResults.forEach((el, idx) => {
            el.style.display = idx >= start && idx < end ? "" : "none";
        });

        renderPagination();
    }

    function renderPagination() {
        const container = document.getElementById("lab-pagination");
        if (!container) return;
        
        container.innerHTML = "";

        const nav = document.createElement("nav");
        const ul = document.createElement("ul");
        ul.className = "pagination justify-content-center";

        const prev = document.createElement("li");
        prev.className = `page-item ${currentPage === 1 ? "disabled" : ""}`;
        prev.innerHTML = `<a class="page-link" href="#">Previous</a>`;
        prev.onclick = (e) => {
            e.preventDefault();
            if (currentPage > 1) {
                currentPage--;
                showPage(currentPage);
            }
        };
        ul.appendChild(prev);

        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement("li");
            li.className = `page-item ${i === currentPage ? "active" : ""}`;
            li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            li.onclick = (e) => {
                e.preventDefault();
                currentPage = i;
                showPage(currentPage);
            };
            ul.appendChild(li);
        }

        const next = document.createElement("li");
        next.className = `page-item ${currentPage === totalPages ? "disabled" : ""}`;
        next.innerHTML = `<a class="page-link" href="#">Next</a>`;
        next.onclick = (e) => {
            e.preventDefault();
            if (currentPage < totalPages) {
                currentPage++;
                showPage(currentPage);
            }
        };
        ul.appendChild(next);

        nav.appendChild(ul);
        container.appendChild(nav);
    }

    if (labResults.length > resultsPerPage) {
        showPage(currentPage);
    }
});
  </script>
<script>
// Toggle sidebar
document.getElementById('logoToggle').addEventListener('click', function() {
  const sidebar = document.getElementById('sidebar');
  sidebar.classList.toggle('collapsed');
  
  // Save state to localStorage
  const isCollapsed = sidebar.classList.contains('collapsed');
  localStorage.setItem('sidebarCollapsed', isCollapsed);
});

// Check state on page load
document.addEventListener('DOMContentLoaded', function() {
  const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
  if (isCollapsed) {
    document.getElementById('sidebar').classList.add('collapsed');
  }
  
  // Set active menu item based on current page
  const currentPage = window.location.href.split('page=')[1] || 'dashboard-pasien';
  document.querySelectorAll('.sidebar-link').forEach(link => {
    link.classList.remove('active');
    if (link.getAttribute('href').includes(currentPage)) {
      link.classList.add('active');
    }
  });
});
</script>