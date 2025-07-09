<?php
// Diasumsikan $data_pasien sudah di-query dari controller
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Daftar Pasien</title>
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
      <h1>Daftar Pasien</h1>
      <p>Data lengkap pasien yang terdaftar</p>
    </div>

    <div class="form-container">
        <div class="list-pasien-header">
          <a href="index.php?page=tambah-pasien" class="btn-tambah-pasien">+ Tambah Pasien</a>
        </div>

        <div class="table-responsive">
          <table class="table table-hover table-bordered table-pasien">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $data_pasien->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                  <td><?= htmlspecialchars($row['username']) ?></td>
                  <td><?= htmlspecialchars($row['alamat']) ?></td>
                  <td><?= $row['tanggal_lahir'] ?></td>
                  <td>
                    <a class="btn-rekam" href="index.php?page=rekam-medis-petugas&id=<?= $row['id'] ?>">
                      <i class="bi bi-journal-medical"></i> Rekam Medis
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
    </div>
  </div>

</body>

</html>