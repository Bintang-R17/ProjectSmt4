<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Petugas - Jadwalkan Konsultasi</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <!-- jQuery UI CSS -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- jQuery UI -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<!-- Timepicker Addon -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-timepicker-addon/1.6.3/jquery-ui-timepicker-addon.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-timepicker-addon/1.6.3/jquery-ui-timepicker-addon.min.css" />
  <link rel="stylesheet" href="/../ProjectSmt4/assets/css/petugas.css">
</head>

<body>
  <!-- SIDEBAR -->
  <div class="sidebar petugas">
    <h2><i class="fas fa-user-shield"></i> Dashboard Petugas</h2>
    <ul>
      <li><a href="index.php?page=dashboard-petugas"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="index.php?page=list-pasien-petugas"><i class="fas fa-users"></i> Data Pasien</a></li>
      <li><a href="index.php?page=list-jadwal-petugas"><i class="fas fa-calendar-alt"></i> Riwayat Penjadwalan</a></li>
      <li><a href="index.php?page=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <div class="navbar-admin mb-3">
      <h2>Permintaan Konsultasi</h2>
      <a href="index.php?page=form-buat-jadwal" class="btn btn-primary mt-2">+ Buat Jadwal Konsultasi</a>
    </div>

    <div class="form-container">
      <?php if (empty($permintaan)): ?>
        <p class="text-muted fst-italic">Tidak ada permintaan konsultasi saat ini.</p>
      <?php else: ?>
        <?php foreach ($permintaan as $r):
          $form_id = "form_" . $r['id'];
          $tanggal_id = "tanggal_" . $r['id'];
          $hariKosong = (new JadwalKonsultasi((new Database())->getConnection()))->getHariKosong($r['dokter_id']);
          $hariList = array_column($hariKosong, 'hari');
          $hariKosongJSON = json_encode($hariList);
          ?>
          <form method="POST" class="form-box shadow-sm p-4 mb-4 bg-white rounded" id="<?= $form_id ?>">
            <p><strong>Pasien:</strong> <?= htmlspecialchars($r['nama_pasien']) ?></p>
            <p><strong>Dokter:</strong> <?= htmlspecialchars($r['nama_dokter']) ?></p>

            <input type="hidden" name="id_konsultasi" value="<?= $r['id'] ?>">

            <div class="mb-3">
              <label for="<?= $tanggal_id ?>" class="form-label">Tanggal:</label>
              <input type="text" name="tanggal" id="<?= $tanggal_id ?>" class="form-control flatpickr-input" 
                     data-hari-kosong='<?= $hariKosongJSON ?>' required>
            </div>

            <div class="mb-3">
              <label for="jam" class="form-label">Jam:</label>
              <input type="text" id="jam_konsultasi" class="form-control" name="jam" />
            </div>

            <p><small class="text-muted">Hari kosong dokter: <?= implode(", ", $hariList) ?></small></p>

            <button type="submit" class="btn btn-success">Jadwalkan</button>
          </form>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- JS Libraries -->
  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Flatpickr JS -->
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

  <!-- Initialize Flatpickr after library is loaded -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize all flatpickr inputs
      document.querySelectorAll('.flatpickr-input').forEach(function(input) {
        const hariKosong = JSON.parse(input.getAttribute('data-hari-kosong'));
        const mapHari = { 'Minggu': 0, 'Senin': 1, 'Selasa': 2, 'Rabu': 3, 'Kamis': 4, 'Jumat': 5, 'Sabtu': 6 };
        const hariKosongIndex = hariKosong.map(h => mapHari[h]);
        
        flatpickr(input, {
          dateFormat: "Y-m-d",
          minDate: "today",
          disable: [
            function(date) {
              return !hariKosongIndex.includes(date.getDay());
            }
          ],
          locale: "id"
        });
      });
    });
    $(function() {
    $('#jam_konsultasi').timepicker({
      timeFormat: 'HH:mm',
      controlType: 'select',
      oneLine: true
    });
  });
  </script>
  
</body>

</html>