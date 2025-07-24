  <?php include __DIR__ . '/../partials/layout.php' ?>

  <div class="main-content">
    <header class="navbar navbar-pasien">
      <div class="welcome">
        <h1>Riwayat Rekam Medis</h1>
      </div>
    </header>
    <?php if (empty($rekamMedis)): ?>
      <div class="no-data">
        <i class="fas fa-info-circle"></i> Belum ada data rekam medis.
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="rekam-medis-table">
          <thead>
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
            <?php foreach ($rekamMedis as $data): ?>
              <tr>
                <td><?= htmlspecialchars($data['tanggal'] ?? '-') ?></td>
                <td><?= htmlspecialchars($data['jam'] ?? '-') ?></td>
                <td><?= htmlspecialchars($data['nama_pasien'] ?? '-') ?></td>
                <td><?= htmlspecialchars($data['keluhan'] ?? '-') ?></td>
                <td><?= htmlspecialchars($data['diagnosa'] ?? '-') ?></td>
                <td><?= htmlspecialchars($data['tindakan'] ?? '-') ?></td>
                <td><?= htmlspecialchars($data['obat'] ?? '-') ?></td>
                <td><?= htmlspecialchars($data['dosis'] ?? '-') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
