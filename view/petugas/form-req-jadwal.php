<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <div class="container mt-5">
        <h2 class="mb-4">Buat Jadwal Konsultasi</h2>
    
        <form method="POST" action="index.php?page=buat-jadwal" class="border p-4 rounded shadow bg-white">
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
                        <option value="<?= $dokter['id'] ?>"><?= $dokter['nama_lengkap'] ?> (<?= $dokter['spesialisasi'] ?>)</option>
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
    
</body>
</html>