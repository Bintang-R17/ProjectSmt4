<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Smartwatch Pasien</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #0274ed;
      --primary-hover: #025ec0;
      --success-color: #28a745;
      --success-hover: #218838;
    }
    
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    
    .container {
      max-width: 1200px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
      padding: 30px;
      margin-top: 30px;
      margin-bottom: 30px;
    }
    
    h2 {
      color: #333;
      font-weight: 600;
      margin-bottom: 0;
    }
    
    .btn-success {
      background-color: var(--success-color);
      border-color: var(--success-color);
      font-weight: 500;
      padding: 8px 16px;
      transition: all 0.3s ease;
    }
    
    .btn-success:hover {
      background-color: var(--success-hover);
      border-color: var(--success-hover);
      transform: translateY(-1px);
    }
    
    .btn-success:active {
      transform: translateY(0);
    }
    
    .alert {
      border-radius: 8px;
      margin-bottom: 25px;
    }
    
    .table {
      margin-top: 20px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }
    
    .table thead {
      background-color: var(--primary-color);
      color: white;
    }
    
    .table th {
      font-weight: 600;
      padding: 12px 15px;
    }
    
    .table td {
      padding: 12px 15px;
      vertical-align: middle;
    }
    
    .table tbody tr {
      transition: background-color 0.2s ease;
    }
    
    .table tbody tr:hover {
      background-color: rgba(2, 116, 237, 0.05);
    }
    
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
      transform: translateY(-1px);
    }
    
    .btn-sm {
      padding: 5px 10px;
      font-size: 0.875rem;
    }
    
    .bi {
      margin-right: 5px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .container {
        padding: 20px;
        margin-top: 15px;
      }
      
      h2 {
        font-size: 1.5rem;
      }
      
      .d-flex {
        flex-direction: column;
        gap: 15px;
      }
      
      .table-responsive {
        overflow-x: auto;
      }
    }
  </style>
</head>
<body>
  <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2><i class="bi bi-smartwatch"></i> Data Smartwatch Pasien</h2>
      <a href="index.php?page=proses-sync-smartwatch&pasien_id=<?= $row['id'] ?>"
        class="btn btn-success"
        onclick="return confirm('Sinkronkan data dari smartwatch?')">
        <i class="bi bi-arrow-repeat"></i> Sinkronkan
      </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th><i class="bi bi-calendar-date"></i> Tanggal</th>
            <th><i class="bi bi-journal-text"></i> Catatan</th>
            <th><i class="bi bi-activity"></i> Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $data_smartwatch->fetch_assoc()): ?>
          <tr>
            <td><?= $row['tanggal'] ?></td>
            <td><?= htmlspecialchars($row['catatan'] ?? '-') ?></td>
            <td>
              <a href="index.php?page=detail-hasil-lab&id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-eye"></i> Detail
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>