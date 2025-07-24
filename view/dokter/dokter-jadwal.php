<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dokter - Atur Hari Kosong</title>
  <link rel="stylesheet" href="jadwal.css">
</head>
<body class="dokter-page">
  <div class="container">
    <h2>Atur Hari Kosong</h2>
    <form method="POST" action="">
      <div class="checkbox-group">
        <?php foreach ($hari_list as $h): ?>
          <label>
            <input type="checkbox" name="hari_kosong[]" value="<?= htmlspecialchars($h) ?>" <?= in_array($h, $hari_kosong_checked) ? 'checked' : '' ?>>
            <?= htmlspecialchars($h) ?>
          </label>
        <?php endforeach; ?>
      </div>
      <button type="submit">Simpan Hari Kosong</button>
    </form>

    <h3>Jadwal Konsultasi</h3>
    <table>
      <tr><th>Pasien</th><th>Tanggal</th><th>Jam</th></tr>
      <?php foreach ($jadwal_list as $row): ?>
        <tr>
          <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
          <td><?= htmlspecialchars($row['tanggal']) ?></td>
          <td><?= htmlspecialchars($row['jam']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>
