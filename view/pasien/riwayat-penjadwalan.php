<?php include __DIR__ . '/../partials/layout.php'; ?>
<div class="main-content"><header class="navbar navbar-pasien">
      <div class="welcome">
        <h1>Riwayat Periksa</h1>
      </div>
      <div class="profile">
        <i class="fas fa-bell"></i>
        <div class="dropdown">
          <i class="fas fa-user-circle"></i> Pasien
          <div class="dropdown-content">
            <a href="#">Profil</a>
            <a href="#">Pengaturan</a>
            <a href="index.php?page=logout">Logout</a>
          </div>
        </div>
      </div>
    </header>
    <div class="table-responsive">
        <table class="rekam-medis-table">
            <thead class="table-dark text-center">
                <tr>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Dokter</th>
                    <th>Pasien</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($data)): ?>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                    <td>
                        <?php
                        if ($row['status'] === 'pending') {
                            echo '<span class="badge bg-warning text-dark">Menunggu Penjadwalan</span>';
                        } elseif ($row['status'] === 'terjadwal') {
                            echo '<span class="badge bg-success">Sudah Dijadwalkan</span>';
                        } elseif ($row['status'] === 'selesai') {
                            echo '<span class="badge bg-primary">Selesai</span>';
                        } else {
                            echo '<span class="badge bg-secondary">' . ucfirst($row['status']) . '</span>';
                        }
                        ?>
                    </td>
                    <td><?= $row['nama_dokter'] ?? '-' ?></td>
                    <td><?= $row['nama_pasien'] ?? '-' ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada riwayat penjadwalan.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    </section>
</div>
</div>