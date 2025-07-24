  <?php include __DIR__ . '/../partials/layout.php' ?>

  <!-- Main Content -->
  <div class="main-content">
    <div class="navbar navbar-admin p-4">
      <div class="welcome">
        <h1>Daftar Pasien</h1>
        <p class="text-muted">Berikut adalah data seluruh pasien yang tercatat</p>
      </div>
    </div>

    <div class="form-container">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Nama Lengkap</th>
                  <th>Alamat</th>
                  <th>Tanggal Lahir</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($data_pasien->num_rows > 0): ?>
                  <?php while ($row = $data_pasien->fetch_assoc()): ?>
                    <tr>
                      <td><?= $row['id'] ?></td>
                      <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                      <td><?= htmlspecialchars($row['alamat']) ?></td>
                      <td><?= $row['tanggal_lahir'] ?></td>
                      <td>
                        <a class="mb-1 btn btn-sm btn-primary" href="index.php?page=detail-pasien&id=<?= $row['user_id'] ?>">
                          <i class="fas fa-vial"></i> Hasil Lab
                        </a>
                        <a class="btn btn-sm btn-success" href="index.php?page=rekam-medis-pasien&id=<?= $row['id'] ?>">
                          <i class="fas fa-notes-medical"></i> Rekam Medis
                        </a>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center text-muted">Tidak ada data pasien yang tersedia.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
