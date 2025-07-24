    <?php include __DIR__ . '/../partials/layout.php' ?>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <div class="navbar navbar-admin">
      <div class="welcome">
        <h1>Buat Jadwal Konsultasi</h1>
      </div>
    </div>
    <div class="form-container">
      <form method="POST" action="index.php?page=buat-jadwal" id="formJadwalLangsung">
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
              <option value="<?= $dokter['dokter_id'] ?>"><?= $dokter['nama_lengkap'] ?> (<?= $dokter['spesialisasi'] ?>)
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
    document.addEventListener("DOMContentLoaded", function () {
      const form = document.querySelector("#formJadwalLangsung");
      const tanggalInput = document.querySelector('input[name="tanggal"]');

      form.addEventListener("submit", function (e) {
        const selectedDate = new Date(tanggalInput.value);
        const now = new Date();

        // Validasi 1: Apakah tanggal valid?
        if (isNaN(selectedDate.getTime())) {
          e.preventDefault();
          Swal.fire({
            icon: "error",
            title: "Tanggal tidak valid",
            text: "Silakan pilih tanggal yang benar.",
          });
          return;
        }

        // Validasi 2: Apakah tahun terlalu besar atau terlalu kecil?
        const year = selectedDate.getFullYear();
        if (year < 2020 || year > 2100) {
          e.preventDefault();
          Swal.fire({
            icon: "error",
            title: "Tahun tidak valid",
            text: "Tahun harus antara 2020 dan 2100.",
          });
          return;
        }

        // Validasi 3: Tidak boleh pilih tanggal yang sudah lewat
        const selectedDateOnly = selectedDate.setHours(0, 0, 0, 0);
        const todayOnly = now.setHours(0, 0, 0, 0);
        if (selectedDateOnly < todayOnly) {
          e.preventDefault();
          Swal.fire({
            icon: "warning",
            title: "Tanggal sudah lewat",
            text: "Silakan pilih tanggal hari ini atau setelahnya.",
          });
          return;
        }
      });
    });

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
  <?php if (isset($_SESSION['success'])): ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= $_SESSION["success"] ?>',
    timer: 2000,
    showConfirmButton: false
  }).then(() => {
    // setelah alert selesai, redirect ke halaman list jadwal
    window.location.href = "index.php?page=list-jadwal-petugas";
  });
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

  </script>
