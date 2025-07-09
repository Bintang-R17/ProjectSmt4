<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rekam Medis Pasien</title>

  <!-- Bootstrap 5 -->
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
    <div class="navbar navbar-admin">
      <div class="welcome">
        <h1>Rekam Medis Pasien</h1>
        <p>Data pemeriksaan & tindakan medis yang telah dilakukan</p>
      </div>
    </div>

    <div class="form-container">
      <div class="card-header">
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
              <tr>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Pasien</th>
                <th>Keluhan</th>
                <th>Diagnosa</th>
                <th>Tindakan</th>
                <th>Obat</th>
                <th>Dosis</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($rekam_medis)): ?>
                <?php foreach ($rekam_medis as $hasil): ?>
                  <tr>
                    <td><?= htmlspecialchars($hasil['tanggal']) ?></td>
                    <td><?= htmlspecialchars($hasil['jam']) ?></td>
                    <td><?= htmlspecialchars($hasil['nama_pasien']) ?></td>
                    <td><?= htmlspecialchars($hasil['keluhan']) ?></td>
                    <td><?= htmlspecialchars($hasil['diagnosa']) ?></td>
                    <td><?= htmlspecialchars($hasil['tindakan']) ?></td>
                    <td><?= htmlspecialchars($hasil['obat']) ?></td>
                    <td><?= htmlspecialchars($hasil['dosis']) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" class="text-center">Tidak ada data rekam medis.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>