<?php include __DIR__ . '/../partials/layout.php' ?>

<!-- Main Content -->
<div class="main-content container-page">
    <!-- Header -->
    <div class="navbar navbar-admin p-4">
        <div class="welcome">
            <h1><i class=""></i>Data Smartwatch</h1>
            <p class="text-muted">Statistik dan aktivitas pasien berdasarkan Smartwatch</p>
        </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="form-container">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasil_lab as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                                <td><?= htmlspecialchars($row['catatan']) ?></td>
                                <td>
                                    <a href="index.php?page=detail-hasil-lab&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <a href="index.php?page=list-hasil-lab&user_id=<?= $userId ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Riwayat Lab
                </a>
            </div>
        </div>
        </div>
    </div>
</div>
</body>
</html>
