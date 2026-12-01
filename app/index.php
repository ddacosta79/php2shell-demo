<?php
// Customer portal: account overview and statement upload.
session_start();
$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;

// Machine-readable status, used by health checks: /?format=json
if (($_GET['format'] ?? '') === 'json') {
    header('Content-Type: application/json');
    echo json_encode([
        'app' => 'customer-portal',
        'status' => 'ok',
        'php_version' => PHP_VERSION,
    ]);
    exit;
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Customer portal</title>
<style>
 body{font-family:system-ui,sans-serif;max-width:640px;margin:3rem auto;padding:0 1rem;color:#161616}
 td{padding:.3rem 1rem .3rem 0}
</style></head>
<body>
<h1>Customer portal</h1>
<table>
 <tr><td>Session visits</td><td><?= (int) $_SESSION['visits'] ?></td></tr>
 <tr><td>Server time</td><td><?= htmlspecialchars(date('Y-m-d H:i')) ?></td></tr>
</table>
<form method="post" enctype="multipart/form-data">
 <p><label>Upload a statement: <input type="file" name="statement"></label>
 <button type="submit">Upload</button></p>
</form>
<?php if (!empty($_FILES['statement']['name'])): ?>
 <p>Received <code><?= htmlspecialchars(basename($_FILES['statement']['name'])) ?></code>
 (<?= (int) $_FILES['statement']['size'] ?> bytes).</p>
<?php endif; ?>
</body>
</html>
