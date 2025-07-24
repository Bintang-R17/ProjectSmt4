<?php include __DIR__ . '/../partials/layout.php' ?>

  <!-- Main Content -->
  <div class="main-content">
    <div class="navbar navbar-admin p-4 mb-4">
      <div class="welcome">
        <h1>Atur Hari Kosong</h1>
          <p class="text-muted">Atur Jadwal Kosong dan Status Jadwal Terkini</p>
      </div>
    </div>

    <!-- Form Hari Kosong -->
    <div class="form-container mb-4">
      <div class="card"><div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Pilih Hari Anda Tersedia:</label>
          <div class="row">
            <?php
            $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            foreach ($hari_list as $h) {
              echo '
              <div class="col-md-2 col-4">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="hari_kosong[]" value="' . $h . '" id="hari_' . $h . '">
                  <label class="form-check-label" for="hari_' . $h . '">' . $h . '</label>
                </div>
              </div>';
            }
            ?>
          </div>
        </div>
        <button type="submit" class="btn btn-success">Simpan Hari Kerja</button>
      </form>
      </div></div>
    </div>

    <!-- Jadwal Konsultasi -->
    <div class="form-container">
      <div class="card">
        <div class="card-body">
          <h3 class="mb-3">Jadwal Konsultasi</h3>
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>Pasien</th>
                  <th>Tanggal</th>
                  <th>Jam</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($jadwal as $row) : ?>
                  <tr>
                    <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['jam'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td>
                      <a href="index.php?page=periksa&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Periksa</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div> <!-- table-responsive -->
        </div> <!-- card-body -->
      </div> <!-- card -->
    </div> <!-- form-container -->
  </div> <!-- main-content -->

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    // Notifikasi saat form disubmit
    if (form) {
      form.addEventListener("submit", function (e) {
        e.preventDefault();

        Swal.fire({
          icon: 'success',
          title: 'Berhasil!',
          text: 'Hari kerja berhasil disimpan.',
          confirmButtonText: 'Oke'
        }).then(() => {
          form.submit();
        });
      });
    }

    // Notifikasi jika datang dari redirect dengan pesan sesi
    <?php if (isset($_SESSION['success'])): ?>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $_SESSION['success']; ?>',
        confirmButtonText: 'Oke'
      });
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
  });
</script>

