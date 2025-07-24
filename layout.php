<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $title ?? 'Sistem Informasi' ?></title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- HTMX -->
  <script src="https://unpkg.com/htmx.org@1.9.2"></script>

  <!-- CSS Utama -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <!-- Navigasi / Sidebar -->
  <header class="p-3 bg-dark text-white">
    <div class="container d-flex justify-content-between">
      <div><strong>SI Klinik</strong></div>
      <nav>
        <a href="index.php?page=dashboard-pasien" 
           hx-get="index.php?page=dashboard-pasien" 
           hx-target="#main-content"
           hx-push-url="true"
           class="text-white me-3">Dashboard</a>
        <a href="#" class="text-white">Logout</a>
      </nav>
    </div>
  </header>

  <!-- Konten Utama -->
  <main class="container py-4" id="main-content">
    <?= $content ?>
  </main>
</body>
</html>
