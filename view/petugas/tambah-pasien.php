<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Pasien Baru</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="/../ProjectSmt4/assets/css/petugas.css">
  <style></style>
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
        <h1>Tambah Pasien Baru</h1>
        <p>Masukkan data lengkap untuk pasien baru</p>
      </div>
    </div>

    <div class="form-container">
      <h4>Form Tambah Pasien Baru</h4>
      <form method="POST" action="index.php?page=proses-tambah-pasien">
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama_lengkap" class="form-control" required />
        </div>

        <div class="mb-3">
          <label class="form-label">Username (akun login pasien)</label>
          <input type="text" name="username" class="form-control" required />
        </div>

        <div class="mb-3">
          <label class="form-label">Password (akun login pasien)</label>
          <input type="password" name="password" class="form-control" required />
        </div>

        <div class="mb-3">
          <label class="form-label">NIK</label>
          <input type="text" name="nik" class="form-control" required />
        </div>

        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir" class="form-control" required />
        </div>

        <button type="submit" class="btn btn-success">Simpan Pasien</button>
        <a href="index.php?page=list-pasien-petugas" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>