<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sinkronisasi Smartwatch</title>
</head>
<body>
    <h2>Sinkronkan Data dari Smartwatch</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <p style="color: green;"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>

<form method="post" action="index.php?page=proses-sync-smartwatch&id=<?= $_GET['id'] ?>">
    <input type="hidden" name="id" value="<?= $_GET['id'] ?>">
    <button type="submit" name="sync">Sinkronkan</button>
</form>
</body>
</html>
