<!-- view/petugas/list-jadwal.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Jadwal & Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Daftar Riwayat Penjadwalan & Pembayaran</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Nama Pasien</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th>Status Pembayaran</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_jadwal)): ?>
                    <?php foreach ($data_jadwal as $index => $jadwal): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($jadwal['jadwal_id']) ?></td>
                            <td><?= htmlspecialchars($jadwal['nama_pasien']) ?></td>
                            <td><?= htmlspecialchars($jadwal['nama_dokter']) ?></td>
                            <td><?= htmlspecialchars($jadwal['spesialisasi']) ?></td>
                            <td><?= htmlspecialchars($jadwal['tanggal']) ?></td>
                            <td><?= htmlspecialchars($jadwal['jam']) ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    $jadwal['status'] === 'terjadwal' ? 'primary' : 
                                    ($jadwal['status'] === 'selesai' ? 'success' : 'danger') ?>">
                                    <?= htmlspecialchars($jadwal['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= $jadwal['status_pembayaran'] ? 
                                    '<span class="badge bg-' . 
                                    ($jadwal['status_pembayaran'] === 'settlement' ? 'success' : 'warning') . '">' .
                                    htmlspecialchars($jadwal['status_pembayaran']) . '</span>'
                                    : '<span class="text-muted">Belum Dibayar</span>' ?>
                            </td>
                            <td><?= htmlspecialchars($jadwal['metode_pembayaran'] ?? '-') ?></td>
                            <td><?= $jadwal['nominal'] ? 'Rp ' . number_format($jadwal['nominal'], 0, ',', '.') : '-' ?></td>
                            <td>
                                <?php if ($jadwal['status_pembayaran'] !== 'settlement'): ?>
                                    <button 
                                        class="btn btn-primary btn-sm" 
                                        onclick="bayar(<?= $jadwal['jadwal_id'] ?>)">
                                        Bayar
                                    </button>
                                <?php else: ?>
                                    <span class="badge bg-success">Sudah Dibayar</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="10" class="text-center">Tidak ada data jadwal.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Midtrans Snap JS -->
<script
  src="https://app.sandbox.midtrans.com/snap/snap.js"
  data-client-key="Mid-client-S1tc8s-xaaUD6GFb"
></script>

<script>
  function bayar(jadwalId) {
    fetch("index.php?page=bayar&jadwal_id=" + jadwalId)
  .then((res) => res.json())
  .then((data) => {
    if (data.error) {
      console.error("Error dari server:", data.error);
      alert("Gagal: " + data.error);
      return;
    }

    snap.pay(data.token, {
      onSuccess: function (result) {
        alert("Transaksi berhasil!");
        location.reload();
      },
      onPending: function (result) {
        alert("Menunggu pembayaran...");
      },
      onError: function (result) {
        alert("Gagal melakukan pembayaran.");
      },
    });
  })
  .catch((error) => {
    console.error("Gagal mengambil token:", error);
    alert("Terjadi kesalahan.");
  });
  }
</script>

</body>
</html>
