  <?php include __DIR__ . '/../partials/layout.php' ?>

  <div class="main-content">
    <header class="navbar navbar-pasien">
      <div class="welcome">
        <h1 class="fw">Hasil Smartwatch</h1>
      </div>
      <div class="profile">
        <i class="fas fa-bell"></i>
        <div class="dropdown">
          <i class="fas fa-user-circle"></i> Pasien
          <div class="dropdown-content">
            <a href="#">Profil</a>
            <a href="#">Pengaturan</a>
            <a href="index.php?page=logout">Logout</a>
          </div>
        </div>
      </div>
    </header>
<?php
$grouped = [];
foreach ($data as $row) {
    $grouped[$row['hasil_lab_id']]['tanggal'] = $row['tanggal'];
    $grouped[$row['hasil_lab_id']]['catatan'] = $row['catatan'];
    $grouped[$row['hasil_lab_id']]['jenis_pemeriksaan'] = $row['jenis_pemeriksaan'];
    $grouped[$row['hasil_lab_id']]['parameter'][] = $row;
}
?>
<form id="syncForm" method="post" action="index.php?page=proses-smartwatch&id=<?= htmlspecialchars($_SESSION['user_id']) ?>">
  <input type="hidden" name="id" value="<?= htmlspecialchars($_SESSION['user_id']) ?>">

  <button type="button" class="sync-button btn btn-primary d-flex align-items-center gap-2" id="syncButton">
      <i class="fas fa-sync-alt"></i> Sinkronkan
      <div id="spinner" class="spinner-border spinner-border-sm text-light ms-2 d-none" role="status"></div>
  </button>
</form>


<?php foreach ($grouped as $id => $hasil): ?>
    <div class="card card-rounded-sm mb-4 lab-result">
        <h4 class="text-primary"><?= htmlspecialchars($hasil['jenis_pemeriksaan']) ?> <small class="text-muted">(<?= $hasil['tanggal'] ?>)</small></h4>
        <p>Catatan: <?= htmlspecialchars($hasil['catatan']) ?></p>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Parameter</th>
                        <th>Nilai</th>
                        <th>Normal</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasil['parameter'] as $param): ?>
                        <?php
                            $abnormal = $param['nilai'] < $param['nilai_min'] || $param['nilai'] > $param['nilai_max'];
                            $highlight = $abnormal ? 'text-danger fw-bold' : '';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($param['nama_parameter'] ?? '') ?></td>
                            <td class="<?= $highlight ?>"><?= htmlspecialchars($param['nilai'] ?? '') ?></td>
                            <td><?= ($param['nilai_min'] ?? '') . ' - ' . ($param['nilai_max'] ?? '') ?></td>
                            <td><?= htmlspecialchars($param['satuan'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>
<div id="lab-pagination" class="mt-4"></div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const labResults = Array.from(document.querySelectorAll(".lab-result"));
    const resultsPerPage = 5;
    const totalPages = Math.ceil(labResults.length / resultsPerPage);
    let currentPage = 1;

    function showPage(page) {
        const start = (page - 1) * resultsPerPage;
        const end = start + resultsPerPage;

        labResults.forEach((el, idx) => {
            el.style.display = idx >= start && idx < end ? "" : "none";
        });

        renderPagination();
    }

    function renderPagination() {
        const container = document.getElementById("lab-pagination");
        container.innerHTML = "";

        const nav = document.createElement("nav");
        const ul = document.createElement("ul");
        ul.className = "pagination justify-content-center";

        const prev = document.createElement("li");
        prev.className = `page-item ${currentPage === 1 ? "disabled" : ""}`;
        prev.innerHTML = `<a class="page-link" href="#">Previous</a>`;
        prev.onclick = (e) => {
            e.preventDefault();
            if (currentPage > 1) {
                currentPage--;
                showPage(currentPage);
            }
        };
        ul.appendChild(prev);

        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement("li");
            li.className = `page-item ${i === currentPage ? "active" : ""}`;
            li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            li.onclick = (e) => {
                e.preventDefault();
                currentPage = i;
                showPage(currentPage);
            };
            ul.appendChild(li);
        }

        const next = document.createElement("li");
        next.className = `page-item ${currentPage === totalPages ? "disabled" : ""}`;
        next.innerHTML = `<a class="page-link" href="#">Next</a>`;
        next.onclick = (e) => {
            e.preventDefault();
            if (currentPage < totalPages) {
                currentPage++;
                showPage(currentPage);
            }
        };
        ul.appendChild(next);

        nav.appendChild(ul);
        container.appendChild(nav);
    }

    if (labResults.length > resultsPerPage) {
        showPage(currentPage);
    }
});
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("syncForm");
    const button = document.getElementById("syncButton");
    const spinner = document.getElementById("spinner");

    button.addEventListener("click", function () {
        // Tambahkan animasi spinner
        spinner.classList.remove("d-none");
        button.setAttribute("disabled", true);
        button.innerHTML = `<i class="fas fa-sync-alt fa-spin"></i> Sinkronkan <div class="spinner-border spinner-border-sm text-light ms-2" role="status"></div>`;

        // Tunda submit 3 detik
        setTimeout(() => {
            form.submit();
        }, 3000);
    });
});

</script>
<script src="assets/js/styling.js"></script>
</body>
</html>