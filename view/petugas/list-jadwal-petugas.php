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
    <link rel="stylesheet" href="/../ProjectSmt4/assets/css/petugas.css">
    
</head>

<body>
    <!-- SIDEBAR -->
    <div class="sidebar petugas">
        <h2><i class="fas fa-user-shield"></i> Dashboard Petugas</h2>
        <ul>
            <li><a href="index.php?page=dashboard-petugas"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="index.php?page=list-pasien-petugas"><i class="fas fa-users"></i> Data Pasien</a></li>
            <li><a href="index.php?page=list-jadwal-petugas"><i class="fas fa-calendar-alt"></i> Riwayat Penjadwalan</a></li>
            <li><a href="index.php?page=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="navbar-admin">
            <h1>Daftar Riwayat Penjadwalan & Pembayaran</h1>
        </div>

        <div class="body-card">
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
        // Data dari PHP
        let allData = <?php echo isset($data_jadwal) ? json_encode($data_jadwal, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) : '[]'; ?>;
        // Adaptasi agar field JS sesuai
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

        // Fungsi untuk mengubah jumlah data per halaman
        function changeEntriesPerPage() {
            entriesPerPage = parseInt(document.getElementById('entriesPerPage').value);
            currentPage = 1;
            displayData();
        }

        // Fungsi untuk mencari data
        function searchTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            
            if (searchTerm === '') {
                filteredData = [...allData];
            } else {
                filteredData = allData.filter(item => 
                    item.nama_pasien.toLowerCase().includes(searchTerm) ||
                    item.nama_dokter.toLowerCase().includes(searchTerm) ||
                    item.spesialisasi.toLowerCase().includes(searchTerm)
                );
            }
            
            currentPage = 1;
            displayData();
        }

        // Fungsi untuk menampilkan data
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

        // Fungsi untuk mendapatkan badge status
        function getStatusBadge(status) {
            let badgeClass = 'primary';
            if (status === 'selesai') badgeClass = 'success';
            else if (status === 'dibatalkan') badgeClass = 'danger';
            
            return `<span class="badge bg-${badgeClass}">${status}</span>`;
        }

        // Fungsi untuk mendapatkan badge pembayaran
        function getPaymentBadge(statusPembayaran) {
            if (!statusPembayaran) {
                return '<span class="text-muted">Belum Dibayar</span>';
            }
            
            const badgeClass = statusPembayaran === 'settlement' ? 'success' : 'warning';
            return `<span class="badge bg-${badgeClass}">${statusPembayaran}</span>`;
        }

        // Fungsi untuk mendapatkan tombol aksi
        function getActionButton(jadwalId, statusPembayaran) {
            if (statusPembayaran === 'settlement') {
                return '<span class="badge bg-success">Sudah Dibayar</span>';
            }
            
            return `<button class="btn btn-primary btn-sm" onclick="bayar(${jadwalId})">Bayar</button>`;
        }

        // Fungsi untuk update pagination
        function updatePagination() {
            const totalPages = Math.ceil(filteredData.length / entriesPerPage);
            const paginationControls = document.getElementById('paginationControls');
            
            let paginationHTML = '';
            
            // Previous button
            if (currentPage > 1) {
                paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${currentPage - 1})">Previous</a></li>`;
            } else {
                paginationHTML += `<li class="page-item disabled"><span class="page-link">Previous</span></li>`;
            }
            
            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                if (i === currentPage) {
                    paginationHTML += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
                } else {
                    paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${i})">${i}</a></li>`;
                }
            }
            
            // Next button
            if (currentPage < totalPages) {
                paginationHTML += `<li class="page-item"><a class="page-link" href="#" onclick="goToPage(${currentPage + 1})">Next</a></li>`;
            } else {
                paginationHTML += `<li class="page-item disabled"><span class="page-link">Next</span></li>`;
            }
            
            paginationControls.innerHTML = paginationHTML;
            
            // Update pagination info
            document.getElementById('paginationInfo').textContent = `Halaman ${currentPage} dari ${totalPages}`;
        }

        // Fungsi untuk pindah halaman
        function goToPage(page) {
            currentPage = page;
            displayData();
        }

        // Fungsi untuk update info data
        function updateDataInfo() {
            const startIndex = (currentPage - 1) * entriesPerPage + 1;
            const endIndex = Math.min(startIndex + entriesPerPage - 1, filteredData.length);
            const total = filteredData.length;
            
            document.getElementById('dataInfo').textContent = 
                `Menampilkan ${startIndex} sampai ${endIndex} dari ${total} data`;
        }

        // Midtrans Payment Function
        function bayar(jadwalId) {
            fetch("index.php?page=bayar&jadwal_id=" + jadwalId)
                .then((res) => res.json())
                .then((data) => {
                    if (data.error) {
                        console.error("Error dari server:", data.error);
                        alert("Gagal: " + data.error);
                        return;
                    }

                    snap.pay(data.token, {
                        onSuccess: function () {
                            alert("Transaksi berhasil!");
                            location.reload();
                        },
                        onPending: function () {
                            alert("Menunggu pembayaran...");
                        },
                        onError: function () {
                            alert("Gagal melakukan pembayaran.");
                        },
                    });
                })
                .catch((error) => {
                    console.error("Gagal mengambil token:", error);
                    alert("Terjadi kesalahan.");
                });
        }

        // Initialize pada saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            displayData();
        });
    </script>
</body>

</html>