<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Buat Jadwal Konsultasi</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
    <div class="navbar navbar-admin">
      <div class="welcome">
        <h1>Buat Jadwal Konsultasi</h1>
      </div>
    </div>
    <div class="form-container">
      <form method="POST" action="index.php?page=buat-jadwal">
        <h4>Form Tambah Pasien Baru</h4>
        <div class="mb-3">
          <label class="form-label">Pasien:</label>
          <select name="id_pasien" class="form-select" required>
            <option value="">-- Pilih Pasien --</option>
            <?php foreach ($data_pasien as $pasien): ?>
              <option value="<?= $pasien['id'] ?>"><?= $pasien['nama_lengkap'] ?> (<?= $pasien['nik'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Dokter:</label>
          <select name="id_dokter" class="form-select" required>
            <option value="">-- Pilih Dokter --</option>
            <?php foreach ($data_dokter as $dokter): ?>
              <option value="<?= $dokter['id'] ?>"><?= $dokter['nama_lengkap'] ?> (<?= $dokter['spesialisasi'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal:</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Jam:</label>
          <input type="time" name="jam" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
      </form>
    </div>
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