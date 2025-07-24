  </div>
  <?php if (isset($_SESSION['success_message'])): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '<?= $_SESSION['success_message'] ?>',
        confirmButtonText: 'OK'
    });
</script>
<?php unset($_SESSION['success_message']); endif; ?>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="assets/js/styling.js"></script>
</body>
</html>