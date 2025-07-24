<?php include __DIR__ . '/../partials/layout.php' ?>
<header class="navbar navbar-pasien">
  <div class="welcome">
    <h1>Hasil Lab</h1>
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

<div class="main-content">
  <div class="card p-4">
    <h2 class="mb-4">Riwayat Hasil Lab Saya</h2>

    <?php
    $currentLabId = null;
    foreach ($labData as $index => $row):
        $isNewLab = $currentLabId !== $row['hasil_lab_id'];
        if ($isNewLab):
            if ($index !== 0) {
                echo '</tbody></table><hr class="table-divider">';
            }
            $currentLabId = $row['hasil_lab_id'];
    ?>
        <h4 class="mt-4"><?= htmlspecialchars($row['jenis_pemeriksaan']) ?> - <?= $row['tanggal'] ?></h4>
        <p class="lab-note"><strong>Catatan:</strong> <?= htmlspecialchars($row['catatan']) ?></p>
        <div class="table-responsive">
            <table class="rekam-medis-table">
                <thead>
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

    <a href="index.php?page=dashboard-pasien" class="btn-back">
      <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
  </div>
</div>