<div id="sidebar" class="sidebar universal-sidebar">
  <h2 class="logo-heading" id="logoToggle" style="cursor: pointer;">
    <img src="assets/img/logo.png" alt="Logo">
    <span>OneClick</span>
  </h2>
  <ul>
    <li data-tooltip="Dashboard">
      <a href="index.php?page=dashboard-dokter" class="sidebar-link">
        <i class="fas fa-home"></i>
        <span>Dashboard</span>
      </a>
    </li>
    <li data-tooltip="Pasien">
      <a href="index.php?page=manage-pasien" class="sidebar-link">
        <i class="fas fa-users"></i>
        <span>Daftar Pasien</span>
      </a>
    </li>
    <li data-tooltip="Jadwal Konsultasi">
      <a href="index.php?page=list-jadwal" class="sidebar-link">
        <i class="fas fa-calendar-check"></i>
        <span>Jadwal Konsultasi</span>
      </a>
    </li>
    <li data-tooltip="Logout">
      <a href="index.php?page=logout" class="sidebar-link" onclick="return confirm('Yakin ingin logout?')">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </a>
    </li>
  </ul>
</div>