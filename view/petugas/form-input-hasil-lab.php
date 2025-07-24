<?php
// view/petugas/form-input-hasil-lab.php
// Form input hasil lab berdasarkan parameter
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Hasil Lab</title>
    <link rel="stylesheet" href="/ProjectSmt4/assets/css/petugas.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body class="petugas">
<div class="main-content">
    <div class="container-page">
        <div class="form-container mt-4 mb-4">
            <h4 class="mb-4"><i class="fas fa-vial"></i> Input Hasil Lab</h4>
            <form action="index.php?page=input-hasil-lab" method="POST">
                <div class="mb-3">
                    <label for="user_id" class="form-label">Pasien</label>
                    <select name="user_id" id="user_id" class="form-control" required>
                        <option value="">-- Pilih Pasien --</option>
                        <?php if (!empty($pasien)) foreach ($pasien as $p): ?>
                            <option value="<?= htmlspecialchars($p['id']) ?>"><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="jenis_id" class="form-label">Jenis Pemeriksaan</label>
                    <select name="jenis_id" id="jenis_id" class="form-control" required>
                        <option value="">-- Pilih Jenis Pemeriksaan --</option>
                        <?php if (!empty($jenis)) foreach ($jenis as $j): ?>
                            <option value="<?= htmlspecialchars($j['id']) ?>"><?= htmlspecialchars($j['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea name="catatan" id="catatan" class="form-control" rows="2"></textarea>
                </div>
                <div id="parameter-fields" class="mb-3">
                    <!-- Parameter fields will be loaded here via JS -->
                </div>
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Hasil Lab</button>
                <a href="index.php?page=list-hasil-lab" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<script src="/ProjectSmt4/assets/js/lab-analysis.js"></script>
</body>
</html>
