<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Hasil Lab Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="mb-4">Riwayat Hasil Lab Saya</h2>

    <?php
    $currentLabId = null;
    foreach ($labData as $index => $row):
        $isNewLab = $currentLabId !== $row['hasil_lab_id'];
        if ($isNewLab):
            if ($index !== 0) {
                echo '</tbody></table><hr>';
            }
            $currentLabId = $row['hasil_lab_id'];
    ?>
        <h4 class="mt-4"><?= htmlspecialchars($row['jenis_pemeriksaan']) ?> - <?= $row['tanggal'] ?></h4>
        <p><strong>Catatan:</strong> <?= htmlspecialchars($row['catatan']) ?></p>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-secondary">
                    <tr>
                        <th>Parameter</th>
                        <th>Nilai</th>
                        <th>Normal</th>
                    </tr>
                </thead>
                <tbody>
    <?php
        endif;
    ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_parameter']) ?></td>
            <td><?= htmlspecialchars($row['nilai']) . ' ' . $row['satuan'] ?></td>
            <td><?= $row['nilai_min'] ?> - <?= $row['nilai_max'] ?> <?= $row['satuan'] ?></td>
        </tr>
    <?php endforeach; ?>

    <?php if ($currentLabId): ?>
        </tbody></table>
    <?php endif; ?>

    <a href="index.php?page=dashboard-pasien" class="btn btn-secondary mt-4">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

</body>
</html>
