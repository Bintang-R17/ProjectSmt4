<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Rujukan</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="/../ProjectSmt4/assets/css/petugas.css">
</head>

<body>
  <!-- SIDEBAR -->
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
      <h1>Daftar Rujukan</h1>
      <p>Data pasien yang dirujuk beserta diagnosa dan status</p>
    </div>

    <div class="body-card">
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>Tanggal</th>
              <th>Pasien</th>
              <th>Dokter Pengirim</th>
              <th>Keluhan</th>
              <th>Diagnosa</th>
              <th>Tindakan</th>
              <th>Obat</th>
              <th>Dosis</th>
              <th>Catatan</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($data_rujukan)): ?>
              <?php foreach ($data_rujukan as $r): ?>
                <tr>
                  <td><?= htmlspecialchars($r['tanggal_rujukan']) ?></td>
                  <td><?= htmlspecialchars($r['nama_pasien']) ?></td>
                  <td><?= htmlspecialchars($r['nama_dokter']) ?></td>
                  <td><?= htmlspecialchars($r['keluhan']) ?></td>
                  <td><?= htmlspecialchars($r['diagnosa']) ?></td>
                  <td><?= htmlspecialchars($r['tindakan']) ?></td>
                  <td><?= htmlspecialchars($r['obat']) ?></td>
                  <td><?= htmlspecialchars($r['dosis']) ?></td>
                  <td><?= htmlspecialchars($r['catatan']) ?></td>
                  <td>
                    <span
                      class="badge bg-<?= $r['status'] == 'diterima' ? 'success' : ($r['status'] == 'ditolak' ? 'danger' : 'warning') ?>">
                      <?= htmlspecialchars(ucfirst($r['status'])) ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="10" class="text-center">Belum ada data rujukan.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>