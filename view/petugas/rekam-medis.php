  <?php include __DIR__ . '/../partials/layout.php' ?>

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
