  <?php include __DIR__ . '/../partials/layout.php' ?>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <div class="navbar navbar-admin">
      <h1>Daftar Pasien</h1>
      <p>Data lengkap pasien yang terdaftar</p>
    </div>

    <div class="form-container">
        <div class="list-pasien-header">
          <a href="index.php?page=tambah-pasien" class="btn-tambah-pasien">Tambah Pasien</a>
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
                    <a class="btn-rekam" href="index.php?page=hasil-lab&id=<?= $row['id'] ?>">
                      <i class="bi bi-smartwatch"></i> Data Smartwatch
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