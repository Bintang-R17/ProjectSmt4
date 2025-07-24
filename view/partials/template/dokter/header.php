<?php
$jadwal_hari_ini = 3;
$total_pasien = 5;
$rekam_medis_bulan_ini = 2;
$total = $jadwal_hari_ini + $total_pasien + $rekam_medis_bulan_ini;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Dokter</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">    
  <link rel="stylesheet" href="assets/css/dokter.css">    
  <link rel="stylesheet" href="assets/css/pasien.css">    
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    /* === GLOBAL === */
body {
  font-family: "Segoe UI", sans-serif;
  background-color: #f6f9fc;
  margin: 0;
  padding: 0;
  color: #333;
}

/* === MAIN CONTENT === */
.main-content {
  margin-left: 260px; /* jika ada sidebar */
  padding: 20px;
}

/* === NAVBAR ADMIN === */
.navbar-admin {
  background-color: #ffffff;
  border-bottom: 1px solid #e0e0e0;
  margin-bottom: 20px;
}

.navbar-admin h1 {
  font-size: 28px;
  font-weight: bold;
  margin-bottom: 5px;
}

.navbar-admin p {
  font-size: 14px;
  color: #777;
}

/* === FORM CONTAINER === */
.form-container {
  max-width: 100%;
}

/* === CARD === */
.card {
  border: none;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  background-color: #ffffff;
}

.card-body {
  padding: 20px;
}

/* === TABLE === */
.table {
  width: 100%;
  border-collapse: collapse;
  background-color: #fff;
}

.table th,
.table td {
  padding: 12px 15px;
  text-align: left;
  vertical-align: middle;
}

.table th {
  background-color: #f4f6f9;
  font-weight: 600;
  color: #333;
}

.table td {
  background-color: #fff;
}

.table-striped tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

/* === BUTTONS === */
.btn {
  padding: 6px 10px;
  font-size: 13px;
  border-radius: 6px;
  text-decoration: none;
  color: #fff;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.btn-primary {
  background-color: #007bff;
  border: none;
}

.btn-success {
  background-color: #28a745;
  border: none;
}

.btn:hover {
  opacity: 0.9;
}

/* === RESPONSIVE === */
@media screen and (max-width: 768px) {
  .main-content {
    margin-left: 0;
    padding: 10px;
  }

  .navbar-admin h1 {
    font-size: 22px;
  }

  .table th,
  .table td {
    font-size: 12px;
    padding: 8px;
  }

  .btn {
    font-size: 12px;
    padding: 5px 8px;
  }
}
.main-content {
  margin-left: 260px;
  padding: 30px 40px; /* Tambah padding kiri & kanan */
  background-color: #f9f9f9; /* Opsional: warna latar belakang */
  min-height: 100vh; /* Supaya tinggi penuh meskipun kontennya sedikit */
  box-sizing: border-box;
}

.table-responsive {
  margin-top: 20px;
  border-radius: 8px;
  overflow: hidden;
  background: #fff;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  padding: 10px;
}

  </style>
</head>
<body class="dokter">
