<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Riwayat Jadwal & Pembayaran</title>

    <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <link rel="stylesheet" href="assets/css/petugas.css">
    
</head>

<body>
    <div class="sidebar petugas universal-sidebar">
      <h2 class="logo-heading" id="logoToggle" style="cursor: pointer;">
        <img src="assets/img/logo.png" alt="Logo">
        <span>OneClick</span>
      </h2>
      <ul>
        <li data-tooltip="Dashboard">
          <a href="index.php?page=dashboard-petugas" class="sidebar-link">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <li data-tooltip="Data Pasien">
          <a href="index.php?page=list-pasien-petugas" class="sidebar-link">
            <i class="fas fa-users"></i>
            <span>Data Pasien</span>
          </a>
        </li>
        <li data-tooltip="Riwayat Penjadwalan">
          <a href="index.php?page=list-jadwal-petugas" class="sidebar-link">
            <i class="fas fa-calendar-alt"></i>
            <span>Riwayat Pembayaran</span>
          </a>
        </li>
        <li data-tooltip="Jadwalkan">
          <a href="index.php?page=manage-jadwal" class="sidebar-link">
            <i class="fas fa-calendar-alt"></i>
            <span>Manage Jadwal</span>
          </a>
        <li data-tooltip="Jadwalkan">
          <a href="index.php?page=daftar-rujukan" class="sidebar-link">
            <i class="fas fa-paper-plane"></i>
            <span>Daftar Rujukan</span>
          </a>
        </li>
        <li data-tooltip="Logout">
          <a href="index.php?page=logout" class="sidebar-link" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
          </a>
        </li>
      </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="navbar-admin">
            <h1>Daftar Riwayat Penjadwalan & Pembayaran</h1>
        </div>

        <div class="card p-4">
            <!-- Filter dan Pagination Controls -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="entriesPerPage" class="form-label">Tampilkan:</label>
                    <select id="entriesPerPage" class="form-select form-select-sm" onchange="changeEntriesPerPage()">
                        <option value="10">10 data per halaman</option>
                        <option value="20">20 data per halaman</option>
                        <option value="50">50 data per halaman</option>
                        <option value="100">100 data per halaman</option>
                    </select>
                </div>
                <div class="col-md-4 offset-md-4">
                    <label for="searchInput" class="form-label">Cari:</label>
                    <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari nama pasien, dokter, atau spesialisasi..." onkeyup="searchTable()">
                </div>
            </div>

            <!-- Data Info -->
            <div class="row mb-2">
                <div class="col-md-6">
                    <small class="text-muted" id="dataInfo">Menampilkan 0 sampai 0 dari 0 data</small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama Pasien</th>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Status Pembayaran</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- Data akan dimuat di sini oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="row mt-3">
                <div class="col-md-6">
                    <small class="text-muted" id="paginationInfo">Halaman 1 dari 1</small>
                </div>
                <div class="col-md-6">
                    <nav aria-label="Pagination">
                        <ul class="pagination pagination-sm justify-content-end mb-0" id="paginationControls">
                            <!-- Pagination akan dimuat di sini oleh JavaScript -->
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Midtrans Snap JS -->
    <script
      src="https://app.sandbox.midtrans.com/snap/snap.js"
      data-client-key="Mid-client-S1tc8s-xaaUD6GFb"
    ></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Data Management Script -->
    <script>
// ========== Sidebar Active & Klik Efek ==========
const links = document.querySelectorAll(".sidebar-link");
const currentPageURL = window.location.href;

links.forEach((link) => {
  if (currentPageURL.includes(link.getAttribute("href"))) {
    link.classList.add("active");
  }

  // Efek klik (scale kecil)
  link.addEventListener("mousedown", () => {
    link.style.transform = "scale(0.96)";
  });
  link.addEventListener("mouseup", () => {
    link.style.transform = "scale(1)";
  });
  link.addEventListener("mouseleave", () => {
    link.style.transform = "scale(1)";
  });
});

// ========== Toggle Sidebar ==========
document.addEventListener("DOMContentLoaded", function () {
  const toggleBtn = document.getElementById("toggleSidebar");
  const sidebar = document.querySelector(".sidebar");
  const mainContent = document.querySelector(".main-content");

  if (toggleBtn) {
    toggleBtn.addEventListener("click", function () {
      sidebar.classList.toggle("active");
      mainContent.classList.toggle("shifted");
    });
  }
});

// ========== Ambil Data dari PHP ==========
let allData = <?php echo isset($data_jadwal) ? json_encode($data_jadwal, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) : '[]'; ?>;

allData = allData.map(item => ({
  jadwal_id: item.jadwal_id,
  nama_pasien: item.nama_pasien || '-',
  nama_dokter: item.nama_dokter || '-',
  spesialisasi: item.spesialisasi || '-',
  tanggal: item.tanggal || '-',
  jam: item.jam || '-',
  status: item.status || '-',
  status_pembayaran: item.status_pembayaran || '',
  metode_pembayaran: item.metode_pembayaran || '-',
  nominal: item.nominal || 0
}));

let currentPage = 1;
let entriesPerPage = 10;
let filteredData = [...allData];

// ========== Fungsi Ubah Jumlah Per Halaman ==========
function changeEntriesPerPage() {
  entriesPerPage = parseInt(document.getElementById('entriesPerPage').value);
  currentPage = 1;
  displayData();
}

// ========== Fungsi Pencarian ==========
function searchTable() {
  const searchTerm = document.getElementById('searchInput').value.toLowerCase();

  filteredData = searchTerm === ''
    ? [...allData]
    : allData.filter(item =>
        item.nama_pasien.toLowerCase().includes(searchTerm) ||
        item.nama_dokter.toLowerCase().includes(searchTerm) ||
        item.spesialisasi.toLowerCase().includes(searchTerm)
      );

  currentPage = 1;
  displayData();
}

// ========== Fungsi Tampilkan Data ==========
function displayData() {
  const startIndex = (currentPage - 1) * entriesPerPage;
  const endIndex = startIndex + entriesPerPage;
  const currentData = filteredData.slice(startIndex, endIndex);

  const tbody = document.getElementById('tableBody');
  tbody.innerHTML = '';

  if (currentData.length === 0) {
    tbody.innerHTML = '<tr><td colspan="12" class="text-center">Tidak ada data yang ditemukan.</td></tr>';
  } else {
    currentData.forEach((item, index) => {
      const globalIndex = startIndex + index + 1;
      const statusBadge = getStatusBadge(item.status);
      const paymentBadge = getPaymentBadge(item.status_pembayaran);
      const actionButton = getActionButton(item.jadwal_id, item.status_pembayaran);
      const nominalFormat = item.nominal ? 'Rp ' + item.nominal.toLocaleString('id-ID') : '-';

      tbody.innerHTML += `
        <tr>
          <td>${globalIndex}</td>
          <td>${item.jadwal_id}</td>
          <td>${item.nama_pasien}</td>
          <td>${item.nama_dokter}</td>
          <td>${item.spesialisasi}</td>
          <td>${item.tanggal}</td>
          <td>${item.jam}</td>
          <td>${statusBadge}</td>
          <td>${paymentBadge}</td>
          <td>${item.metode_pembayaran}</td>
          <td>${nominalFormat}</td>
          <td>${actionButton}</td>
        </tr>
      `;
    });
  }

  updatePagination();
  updateDataInfo();
}

// ========== Fungsi Badge Status ==========
function getStatusBadge(status) {
  let badgeClass = 'primary';
  if (status === 'selesai') badgeClass = 'success';
  else if (status === 'dibatalkan') badgeClass = 'danger';

  return `<span class="badge bg-${badgeClass}">${status}</span>`;
}

function getPaymentBadge(statusPembayaran) {
  if (!statusPembayaran) return '<span class="text-muted">Belum Dibayar</span>';

  const badgeClass = statusPembayaran === 'settlement' ? 'success' : 'warning';
  return `<span class="badge bg-${badgeClass}">${statusPembayaran}</span>`;
}

// ========== Fungsi Tombol Aksi ==========
function getActionButton(jadwalId, statusPembayaran) {
  const paidStatuses = ['settlement', 'paid', 'success'];
  if (paidStatuses.includes(statusPembayaran.toLowerCase())) {
    return `<span class="badge bg-success py-2 px-3">Sudah Dibayar</span>`;
  }
  return `<button class="btn btn-sm btn-primary px-3 py-1" onclick="bayar(${jadwalId})">Bayar</button>`;
}

// ========== Fungsi Paginasi ==========
function updatePagination() {
  const totalPages = Math.ceil(filteredData.length / entriesPerPage);
  const paginationControls = document.getElementById('paginationControls');

  let html = '';
  html += currentPage > 1
    ? `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${currentPage - 1})">Previous</a></li>`
    : `<li class="page-item disabled"><span class="page-link">Previous</span></li>`;

  for (let i = 1; i <= totalPages; i++) {
    html += i === currentPage
      ? `<li class="page-item active"><span class="page-link">${i}</span></li>`
      : `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${i})">${i}</a></li>`;
  }

  html += currentPage < totalPages
    ? `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${currentPage + 1})">Next</a></li>`
    : `<li class="page-item disabled"><span class="page-link">Next</span></li>`;

  paginationControls.innerHTML = html;
  document.getElementById('paginationInfo').textContent = `Halaman ${currentPage} dari ${totalPages}`;
}

function goToPage(page) {
  currentPage = page;
  displayData();
}

function updateDataInfo() {
  const start = (currentPage - 1) * entriesPerPage + 1;
  const end = Math.min(start + entriesPerPage - 1, filteredData.length);
  const total = filteredData.length;

  document.getElementById('dataInfo').textContent = `Menampilkan ${start} sampai ${end} dari ${total} data`;
}

// ========== Midtrans Payment ==========
function bayar(jadwalId) {
  fetch("index.php?page=bayar&jadwal_id=" + jadwalId)
    .then(res => res.json())
    .then(data => {
      if (data.error) {
        console.error("Error dari server:", data.error);
        alert("Gagal: " + data.error);
        return;
      }

      snap.pay(data.token, {
        onSuccess: () => {
          Swal.fire({
            icon: 'success',
            title: 'Pembayaran Berhasil!',
            text: 'Terima kasih, pembayaran Anda telah dikonfirmasi.',
            confirmButtonText: 'OK'
          }).then(() => location.reload());
        },
        onPending: () => {
          Swal.fire({
            icon: 'info',
            title: 'Menunggu Pembayaran',
            text: 'Silakan selesaikan pembayaran Anda.',
            confirmButtonText: 'OK'
          });
        },
        onError: () => {
          Swal.fire({
            icon: 'error',
            title: 'Gagal Membayar',
            text: 'Terjadi kesalahan saat memproses pembayaran.',
            confirmButtonText: 'Coba Lagi'
          });
        }
      });
    })
    .catch(error => {
      console.error("Gagal mengambil token:", error);
      alert("Terjadi kesalahan.");
    });
}

// ========== Init ==========
document.addEventListener("DOMContentLoaded", () => {
  displayData();
});
  document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success') === '1') {
      Swal.fire({
        title: 'Berhasil!',
        text: 'Jadwal berhasil dibuat.',
        icon: 'success',
        confirmButtonText: 'OK'
      }).then(() => {
        // Setelah klik OK, hapus parameter dari URL (optional)
        window.history.replaceState({}, document.title, "index.php?page=list-jadwal-petugas");
      });
    }
  });
</script>

  <script src="assets/js/styling.js"></script>
</body>

</html>