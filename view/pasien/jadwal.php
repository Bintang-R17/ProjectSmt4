<?php include '../partials/layout.php' ?>
<h3>Status Jadwal Konsultasi Anda</h3>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>Tanggal</th>
      <th>Jam</th>
      <th>Dokter</th>
      <th>Spesialisasi</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $dataJadwal->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['tanggal']) ?></td>
        <td><?= htmlspecialchars($row['jam']) ?></td>
        <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
        <td><?= htmlspecialchars($row['spesialisasi']) ?></td>
        <td>
          <?php
            if ($row['status'] == 'terjadwal') {
                echo "<span class='badge bg-info'>Terjadwal</span>";
            } elseif ($row['status'] == 'selesai') {
                echo "<span class='badge bg-success'>Selesai</span>";
            } elseif ($row['status'] == 'batal') {
                echo "<span class='badge bg-danger'>Batal</span>";
            }
          ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
