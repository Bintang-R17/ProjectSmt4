  <?php include __DIR__ . '/../partials/layout.php' ?>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Header -->
      <div class="navbar navbar-admin p-4">
        <div class="welcome">
          <h1><i class=""></i>Form Pemeriksaan</h1>
          <p class="text-muted">Isikan Form Berdasarkan pemeriksaan</p>
        </div>
      </div>
    <div class="container-page card">

      <div class="form-container">
        <form method="POST" action="index.php?page=simpan-pemeriksaan">
          <input type="hidden" name="konsultasi_id" value="<?= htmlspecialchars($_GET['id']) ?>">

          <div class="mb-3">
            <label for="keluhan" class="form-label">Keluhan</label>
            <textarea class="form-control" name="keluhan" id="keluhan" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label for="diagnosa" class="form-label">Diagnosa</label>
            <textarea class="form-control" name="diagnosa" id="diagnosa" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label for="tindakan" class="form-label">Tindakan/Kelanjutan</label>
            <textarea class="form-control" name="tindakan" id="tindakan" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label for="obat" class="form-label">Obat</label>
            <input type="text" class="form-control" name="obat" id="obat" required>
          </div>

          <div class="mb-3">
            <label for="dosis" class="form-label">Dosis</label>
            <input type="text" class="form-control" name="dosis" id="dosis" required>
          </div>

          <button type="submit" class="btn btn-success">Simpan Pemeriksaan</button>
          <a href="index.php?page=list-jadwal" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</body>

</html>
