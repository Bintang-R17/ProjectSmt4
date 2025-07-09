<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekam Medis Pasien</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Rekam Medis Pasien</h4>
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rekam_medis)) : ?>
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
                                    <td>
                                        <a href="index.php?page=form-rujukan&id_hasil=<?= $hasil['id'] ?>&pasien_id=<?= $hasil['pasien_id'] ?>"
                                           class="btn btn-sm btn-primary">
                                           Kirim
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data rekam medis.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
