  <?php include __DIR__ . '/../partials/layout.php' ?>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <div class="navbar navbar-admin">
      <div class="welcome">
        <h1>Tambah Pasien Baru</h1>
        <p>Masukkan data lengkap untuk pasien baru</p>
      </div>
    </div>

    <div class="form-container">
      <h4>Form Tambah Pasien Baru</h4>
      <div class="list-pasien-header">
        <form method="POST" action="index.php?page=process-ocr" enctype="multipart/form-data" class="form-ocr-container">
          <div class="form-group">
            <input type="file" name="ktp_image" accept="image/*" required>
          </div>
          <button type="submit">Scan KTP</button>
        </form>
        </div>
      <form method="POST" action="index.php?page=proses-tambah-pasien">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama'] ?? '') ?>" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Username (akun login pasien)</label>
          <div class="input-group">
            <input type="text" name="username" id="username" class="form-control" required />
            <button type="button" onclick="generateCredentials()" class="btn btn-outline-secondary">Generate</button>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Password (akun login pasien)</label>
          <input type="text" name="password" id="password" class="form-control" required />
        </div>


        <div class="mb-3">
          <label class="form-label">NIK</label>
          <input type="text" name="nik" value="<?= htmlspecialchars($data['nik'] ?? '') ?>" class="form-control" required />
        </div>

        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Jenis Kelamin</label>
          <input type="text" name="jenis_kelamin" class="form-control" value="<?= htmlspecialchars($data['jenis_kelamin'] ?? '') ?>" />
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($data['tanggal_lahir'] ?? '') ?>" required />
        </div>

        <div class="mb-3">
          <label class="form-label">Agama</label>
          <input type="text" name="agama" class="form-control" value="<?= htmlspecialchars($data['agama'] ?? '') ?>" />
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <input type="text" name="status_perkawinan" class="form-control" value="<?= htmlspecialchars($data['status_perkawinan'] ?? '') ?>" />
        </div>

        <button type="submit" class="btn btn-success">Simpan Pasien</button>
        <a href="index.php?page=list-pasien-petugas" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
   <script>
function generateCredentials() {
  const nama = document.querySelector('input[name="nama"]').value.trim().toLowerCase().replace(/\s+/g, '');
  const rand = Math.floor(100 + Math.random() * 900); // angka 3 digit
  const username = nama ? nama + rand : "user" + rand;
  
  const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$";
  let password = "";
  for (let i = 0; i < 10; i++) {
    password += charset[Math.floor(Math.random() * charset.length)];
  }

  document.getElementById("username").value = username;
  document.getElementById("password").value = password;
}
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/styling.js"></script>

</body>

</html>