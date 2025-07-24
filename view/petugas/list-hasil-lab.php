  <?php include __DIR__ . '/../partials/layout.php' ?>
    
  <div class="main-content">
    <header class="navbar navbar-admin">
      <div class="welcome">
        <h1>Data Smartwatch</h1>
      </div>
      <div class="profile">
        <i class="fas fa-bell"></i>
        <div class="dropdown">
          <i class="fas fa-user-circle"></i> Petugas
          <div class="dropdown-content">
            <a href="#">Profile</a>
            <a href="#">Pengaturan</a>
            <a href="index.php?page=logout">Logout</a>
          </div>
        </div>
      </div>
    </header>
    <div class="">
        <h2><i class="bi bi-clipboard2-pulse"></i> Hasil Lab Pasien</h2>
        
        <form method="post" action="index.php?page=proses-sync-smartwatch&id=<?= htmlspecialchars($_GET['id']) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($_GET['id']) ?>">
            <button type="submit" name="sync" class="btn-sync">
                <i class="bi bi-arrow-repeat"></i> Sinkronkan Data
            </button>
        </form>

        <?php
        $grouped = [];
        foreach ($data as $row) {
            $grouped[$row['hasil_lab_id']]['tanggal'] = $row['tanggal'];
            $grouped[$row['hasil_lab_id']]['catatan'] = $row['catatan'];
            $grouped[$row['hasil_lab_id']]['jenis_pemeriksaan'] = $row['jenis_pemeriksaan'];
            $grouped[$row['hasil_lab_id']]['parameter'][] = $row;
        }
        ?>

        <?php if (!empty($grouped)): ?>
            <?php foreach ($grouped as $id => $hasil): ?>
                <div class="card">
                    <div class="card-body">
                        <h4>
                            <i class="bi bi-clipboard2-check"></i>
                            <?= htmlspecialchars($hasil['jenis_pemeriksaan']) ?> 
                            <span class="badge bg-secondary"><?= $hasil['tanggal'] ?></span>
                        </h4>
                        
                        <?php if (!empty($hasil['catatan'])): ?>
                            <div class="catatan">
                                <strong><i class=" px-2 bi bi-chat-square-text"></i> Catatan:</strong> 
                                <?= htmlspecialchars($hasil['catatan']) ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>Parameter</th>
                                        <th>Nilai</th>
                                        <th>Nilai Normal</th>
                                        <th>Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($hasil['parameter'] as $param): ?>
                                        <?php
                                            $abnormal = $param['nilai'] < $param['nilai_min'] || $param['nilai'] > $param['nilai_max'];
                                            $class = $abnormal ? 'abnormal' : '';
                                        ?>
                                        <tr class="<?= $class ?>">
                                            <td><?= htmlspecialchars($param['nama_parameter'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($param['nilai'] ?? '') ?></td>
                                            <td><?= ($param['nilai_min'] ?? '') . ' - ' . ($param['nilai_max'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($param['satuan'] ?? '') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-data">
                <i class="bi bi-exclamation-circle" style="font-size: 2rem;"></i>
                <p class="mt-3">Belum ada data hasil smartwatch.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>