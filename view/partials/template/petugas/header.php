<?php
$antrian_hari_ini = 8;
$pasien_baru = 5;
$jumlah_rujukan = 2;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Petugas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-timepicker-addon/1.6.3/jquery-ui-timepicker-addon.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-timepicker-addon/1.6.3/jquery-ui-timepicker-addon.min.css" />
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <link rel="stylesheet" href="assets/css/petugas.css">
  <style>
    /* Form Container Styling */
.form-ocr-container {
  max-width: 500px;
  margin: 30px auto;
  padding: 25px;
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

/* File Input Styling */
.form-ocr-container input[type="file"] {
  width: 100%;
  padding: 15px;
  border: 2px dashed #0274ed;
  border-radius: 8px;
  background-color: #f8fafd;
  color: #333;
  font-family: "Segoe UI", sans-serif;
  font-size: 15px;
  transition: all 0.3s ease;
  cursor: pointer;
}

.form-ocr-container input[type="file"]:hover {
  background-color: #e6f0fd;
  border-color: #025ec0;
}

.form-ocr-container input[type="file"]::file-selector-button {
  padding: 10px 15px;
  background-color: #0274ed;
  color: white;
  border: none;
  border-radius: 6px;
  font-family: "Segoe UI", sans-serif;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.3s;
  margin-right: 15px;
}

.form-ocr-container input[type="file"]::file-selector-button:hover {
  background-color: #025ec0;
}

/* Submit Button Styling */
.form-ocr-container button[type="submit"] {
  width: 100%;
  padding: 14px;
  background-color: #0274ed;
  color: white;
  border: none;
  border-radius: 8px;
  font-family: "Segoe UI", sans-serif;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.form-ocr-container button[type="submit"]:hover {
  background-color: #025ec0;
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(2, 116, 237, 0.2);
}

.form-ocr-container button[type="submit"]:active {
  transform: translateY(0);
}

/* Add icon to button */
.form-ocr-container button[type="submit"]::before {
  content: "⎙";
  font-size: 18px;
}

/* Responsive Design */
@media (max-width: 600px) {
  .form-ocr-container {
    margin: 20px 15px;
    padding: 20px;
  }
  
  .form-ocr-container input[type="file"] {
    padding: 12px;
  }
  
  .form-ocr-container button[type="submit"] {
    padding: 12px;
  }
}

:root {
            --primary-color: #0274ed;
            --danger-color: #dc3545;
            --success-color: #28a745;
            --border-radius: 8px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h2 {
            color: #333;
            font-weight: 600;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        h4 {
            color: #444;
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: 500;
            background-color: #f1f8ff;
            padding: 10px 15px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-top: 15px;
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
        
        .abnormal {
            color: var(--danger-color);
            font-weight: bold;
            background-color: rgba(220, 53, 69, 0.05);
        }
        
        .btn-sync {
            background-color: var(--success-color);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: var(--border-radius);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .btn-sync:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        
        .no-data {
            background-color: #f8f9fa;
            border: 1px dashed #dee2e6;
            padding: 20px;
            text-align: center;
            border-radius: var(--border-radius);
            color: #6c757d;
        }
        
        .catatan {
            background-color: #0080ffff;
            padding: 12px 15px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .table-responsive {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
  </style>
</head>
<body class="petugas">
