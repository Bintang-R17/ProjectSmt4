    <?php include __DIR__ . '/../partials/layout.php' ?>

  <div class="main-content">
    <header class="navbar navbar-pasien">
      <div class="welcome">
        <h1>Request Jadwal Konsultasi</h1>
      </div>
    </header>

    <section class="request-jadwal-section">
      <h2><i class="fas fa-calendar-plus"></i> Formulir Permintaan</h2>

      <form class="request-form" action="index.php?page=simpan-request" method="POST">
        <div class="form-group">
          <label for="dokter">Pilih Dokter</label>
          <select id="id_dokter" name="id_dokter" required>
            <option value="">-- Pilih Dokter --</option>
            <?php while ($dokter = $dokters->fetch_assoc()): ?>
              <option value="<?= $dokter['dokter_id'] ?>">
                <?= htmlspecialchars($dokter['nama_lengkap']) ?> - <?= htmlspecialchars($dokter['spesialisasi']) ?>
              </option>
            <?php endwhile; ?>
          </select>

        </div>

        <div class="form-group">
          <label for="keluhan">Keluhan</label>
          <textarea id="keluhan" name="keluhan" rows="4" placeholder="Tulis keluhan Anda..." required></textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Kirim Permintaan</button>
        </div>
      </form>
    </section>
  </div>
