<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Pasien</title>
  <link rel="stylesheet" href="assets/css/dashboard.css">    
  <link rel="stylesheet" href="assets/css/pasien.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
   /* === RESET & GLOBAL === */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Segoe UI", sans-serif;
  background-color: #f6f9fc;
  color: #2a2a2a;
  display: flex;
}

/* === SIDEBAR UMUM === */
.sidebar.universal-sidebar {
  width: 240px;
  height: 100vh;
  background-color: #ffffff;
  padding: 20px;
  position: fixed;
  color: rgb(42, 37, 37);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
  overflow-y: auto;
}

.sidebar.universal-sidebar h2 {
  font-size: 22px;
  margin-bottom: 30px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.sidebar.universal-sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar.universal-sidebar ul li {
  margin-bottom: 15px;
}

.sidebar.universal-sidebar ul li a {
  color: rgb(42, 37, 37);
  text-decoration: none;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 10px;
  border-radius: 6px;
  transition: background-color 0.3s;
}

.sidebar.universal-sidebar ul li a:hover {
  background-color: #0274ed75;
}

/* === MAIN CONTENT === */
.main-content {
  margin-left: 240px;
  padding: 30px;
  width: calc(100% - 240px);
  min-height: 100vh;
}

/* === NAVBAR === */
.navbar {
  padding: 20px 30px;
  background-color: #ffffff;
  margin-bottom: 20px;
  border-radius: 8px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.navbar .welcome h1 {
  font-size: 24px;
  color: #333;
}

.navbar .profile {
  display: flex;
  align-items: center;
  gap: 20px;
}

.navbar .profile i {
  font-size: 20px;
  color: #555;
  cursor: pointer;
}

.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  right: 0;
  background-color: #f9f9f9;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
  z-index: 1;
  border-radius: 8px;
}

.dropdown-content a {
  color: #333;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

.dropdown-content a:hover {
  background-color: #0274ed;
  color: white;
}

.dropdown:hover .dropdown-content {
  display: block;
}

/* === CARD STYLING === */
.card {
  background: #ffffff;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
  margin-bottom: 30px;
  border: none;
}

.card h2 {
  font-size: 22px;
  margin-bottom: 20px;
  color: #333;
}

/* === REQUEST JADWAL SECTION === */
.request-jadwal-section {
  background: #ffffff;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
  margin-bottom: 30px;
}

.request-jadwal-section h2 {
  font-size: 22px;
  margin-bottom: 20px;
  color: #1f1f1f;
  display: flex;
  align-items: center;
  gap: 10px;
}

.request-form label {
  display: block;
  font-weight: 600;
  margin-bottom: 8px;
  color: #333;
}

.request-form select,
.request-form textarea,
.form-control {
  width: 100%;
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 14px;
  font-family: "Segoe UI", sans-serif;
  margin-bottom: 20px;
}

.request-form textarea {
  resize: vertical;
}

.form-actions {
  text-align: right;
}

.btn-submit,
.btn {
  background-color: #0274ed;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  font-size: 15px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  text-decoration: none;
  transition: background-color 0.3s;
}

.btn-submit:hover,
.btn:hover {
  background-color: #025ec0;
}

/* === REKAM MEDIS SECTION === */
.rekam-medis-container {
  margin-left: 240px;
  padding: 30px;
  background-color: #f6f9fc;
  min-height: 100vh;
}

.rekam-medis-container h2 {
  font-size: 24px;
  margin-bottom: 20px;
  color: #333;
  display: flex;
  align-items: center;
  gap: 10px;
}

/* Responsive Table Wrapper */
.table-responsive {
  width: 100%;
  overflow-x: auto;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
  margin-bottom: 30px;
}

/* Tabel */
.rekam-medis-table {
  width: 100%;
  border-collapse: collapse;
  background-color: #ffffff;
  min-width: 900px;
}

.rekam-medis-table thead {
  background-color: #0274ed;
  color: #ffffff;
}

.rekam-medis-table th,
.rekam-medis-table td {
  padding: 14px 16px;
  text-align: left;
  font-size: 14px;
  border-top: 1px solid #e0e0e0;
  border-left: none;
  border-right: none;
}

.rekam-medis-table th {
  font-weight: 600;
  font-size: 15px;
  padding: 16px;
  border: none;
}

/* Perubahan disini - header tabel tidak berubah warna saat hover */
.rekam-medis-table thead tr:hover {
  background-color: #0274ed; /* Tetap biru saat hover */
}

.rekam-medis-table tbody tr:last-child td {
  border-bottom: none;
}

.rekam-medis-table tr:nth-child(even) {
  background-color: #f9f9f9;
}

.rekam-medis-table tbody tr:hover {
  background-color: #f1f8ff;
}

/* Compact table variant */
.rekam-medis-table.compact {
  min-width: auto;
}

.rekam-medis-table.compact td {
  padding: 10px 12px;
}

/* Special styling for time/date columns */
.rekam-medis-table td:first-child,
.rekam-medis-table td:nth-child(2) {
  white-space: nowrap;
}

/* Secondary button */
.btn-secondary {
  background-color: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background-color: #5a6268;
}

.btn-back {
  background-color: #0274ed;
  color: white;
}

.btn-back:hover {
  background-color: #025ec0;
}

/* === NO DATA STYLING === */
.no-data {
  background-color: #fff3cd;
  border: 1px solid #ffeeba;
  padding: 16px;
  border-radius: 8px;
  color: #856404;
  font-size: 15px;
  margin-top: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
}

/* === FORM ELEMENTS === */
.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  font-weight: 600;
  margin-bottom: 8px;
  color: #333;
}

/* === SYNC BUTTON STYLING === */
.sync-button {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  background-color: #0274ed;
  color: white;
  border: none;
  border-radius: 8px;
  font-family: "Segoe UI", sans-serif;
  font-size: 15px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(2, 116, 237, 0.2);
}

.sync-button:hover {
  background-color: #025ec0;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(2, 116, 237, 0.3);
}

.sync-button:active {
  transform: translateY(0);
  box-shadow: 0 2px 6px rgba(2, 116, 237, 0.2);
}

.sync-button i {
  transition: transform 0.5s ease;
}

.sync-button.syncing i {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* For the form wrapper if needed */
form[action*="proses-smartwatch"] {
  display: inline-block;
  margin: 10px 0;
}

/* === RESPONSIVE ADJUSTMENTS === */
@media (max-width: 768px) {
  .main-content {
    margin-left: 0;
    width: 100%;
    padding: 15px;
  }

  .rekam-medis-table th,
  .rekam-medis-table td {
    padding: 12px;
    font-size: 13px;
  }

  .rekam-medis-table.compact td {
    padding: 8px 10px;
  }

  .navbar {
    padding: 15px;
    flex-direction: column;
    align-items: flex-start;
    gap: 15px;
  }

  .card {
    padding: 20px;
  }
}  
</style>
</head>
<body>
  

