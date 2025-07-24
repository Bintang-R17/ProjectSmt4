
    <?php include __DIR__ . '/../partials/layout.php' ?>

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
          <form method="POST" class="form-box shadow-sm p-4 mb-4 bg-white rounded" id="<?= $form_id ?>" onsubmit="return validateForm('<?= $form_id ?>')">
              <p><strong>Pasien:</strong> <?= htmlspecialchars($r['nama_pasien']) ?></p>
              <p><strong>Dokter:</strong> <?= htmlspecialchars($r['nama_dokter']) ?></p>

              <input type="hidden" name="id_konsultasi" value="<?= $r['id'] ?>">

              <div class="mb-3">
                  <label for="<?= $tanggal_id ?>" class="form-label">Tanggal:</label>
                  <input type="text" name="tanggal" id="<?= $tanggal_id ?>" class="form-control flatpickr-input" 
                        data-hari-kosong='<?= $hariKosongJSON ?>' required>
              </div>

              <div class="mb-3">
                  <label for="jam_konsultasi" class="form-label">Jam:</label>
                  <input type="text" id="jam_konsultasi" class="form-control" name="jam" required />
              </div>

              <p><small class="text-muted">Hari kosong dokter: <?= implode(", ", $hariList) ?></small></p>

              <button type="submit" class="btn btn-success">Jadwalkan</button>
          </form>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- JS Libraries -->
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
  function validateForm(formId) {
    const form = document.getElementById(formId);
    const tanggal = form.querySelector('[name="tanggal"]').value.trim();
    const jam = form.querySelector('[name="jam"]').value.trim();

    if (tanggal === '' || jam === '') {
      Swal.fire({
        icon: 'warning',
        title: 'Form Belum Lengkap',
        text: 'Harap isi semua bidang sebelum mengirim jadwal.',
        confirmButtonText: 'Oke'
      });
      return false; // mencegah pengiriman form
    }

    return true; // lanjutkan pengiriman form
  }
  </script>
  
</body>

</html>