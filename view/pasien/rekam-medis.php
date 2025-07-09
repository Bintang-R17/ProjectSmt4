<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Riwayat Rekam Medis</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Riwayat Rekam Medis</h2>

    <?php if (empty($rekamMedis)): ?>
        <p>Belum ada data rekam medis.</p>
    <?php else: ?>
        <table>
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
                        <td><?= isset($data['tanggal']) ? htmlspecialchars($data['tanggal']) : '-' ?></td>
                        <td><?= isset($data['jam']) ? htmlspecialchars($data['jam']) : '-' ?></td>
                        <td><?= isset($data['nama_pasien']) ? htmlspecialchars($data['nama_pasien']) : '-' ?></td>
                        <td><?= isset($data['keluhan']) ? htmlspecialchars($data['keluhan']) : '-' ?></td>
                        <td><?= isset($data['diagnosa']) ? htmlspecialchars($data['diagnosa']) : '-' ?></td>
                        <td><?= isset($data['tindakan']) ? htmlspecialchars($data['tindakan']) : '-' ?></td>
                        <td><?= isset($data['obat']) ? htmlspecialchars($data['obat']) : '-' ?></td>
                        <td><?= isset($data['dosis']) ? htmlspecialchars($data['dosis']) : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>