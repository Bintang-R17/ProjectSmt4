  <?php include __DIR__ . '/../partials/layout.php' ?>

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
