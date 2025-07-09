<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Rujukan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Daftar Rujukan</h4>
        </div>
        <div class="card-body">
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
                        <?php if (!empty($data_rujukan)) : ?>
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
                                        <span class="badge bg-<?= $r['status'] == 'diterima' ? 'success' : ($r['status'] == 'ditolak' ? 'danger' : 'warning') ?>">
                                            <?= htmlspecialchars(ucfirst($r['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="10" class="text-center">Belum ada data rujukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS (opsional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
