<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('index.php');
}

$db = getDB();
$flash = getFlash();

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM certificates WHERE id=?")->execute([$_GET['delete']]);
    setFlash('success', 'Certificate deleted!');
    redirect('certificates.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_certificate'])) {
    $id = $_POST['id'] ?? null;
    $title = $_POST['title'] ?? '';
    $issuer = $_POST['issuer'] ?? '';
    $date_issued = $_POST['date_issued'] ?? '';
    $description = $_POST['description'] ?? '';

    if ($title && $issuer) {
        if ($id) {
            $db->prepare("UPDATE certificates SET title=?, issuer=?, date_issued=?, description=? WHERE id=?")->execute([$title, $issuer, $date_issued, $description, $id]);
            setFlash('success', 'Certificate updated!');
        } else {
            $db->prepare("INSERT INTO certificates (title, issuer, date_issued, description) VALUES (?,?,?,?)")->execute([$title, $issuer, $date_issued, $description]);
            setFlash('success', 'Certificate added!');
        }
        redirect('certificates.php');
    }
}

$edit_cert = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM certificates WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_cert = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all certificates
$certificates = $db->query("SELECT * FROM certificates ORDER BY date_issued DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Certificates — Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #667eea; color: white; }
        .back-btn { color: #667eea; text-decoration: none; font-weight: bold; margin-bottom: 2rem; display: inline-block; }
        .form-card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .cert-table { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-edit { color: #ffc107; }
        .btn-delete { color: #dc3545; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <span class="navbar-brand">📜 Manage Certificates</span>
        </div>
    </nav>

    <div class="container py-5">
        <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>" role="alert">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <h5><?= $edit_cert ? 'Edit Certificate' : 'Add New Certificate' ?></h5>
            <form method="POST">
                <?php if ($edit_cert): ?>
                    <input type="hidden" name="id" value="<?= $edit_cert['id'] ?>">
                <?php endif; ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Certificate Title *</label>
                        <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($edit_cert['title'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Issuer/Organization *</label>
                        <input type="text" class="form-control" name="issuer" value="<?= htmlspecialchars($edit_cert['issuer'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date Issued</label>
                        <input type="date" class="form-control" name="date_issued" value="<?= htmlspecialchars($edit_cert['date_issued'] ?? '') ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($edit_cert['description'] ?? '') ?></textarea>
                </div>
                <button type="submit" name="save_certificate" class="btn btn-primary"><i class="fas fa-save"></i> Save Certificate</button>
                <?php if ($edit_cert): ?>
                    <a href="certificates.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="cert-table">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Issuer</th>
                        <th>Date Issued</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($certificates as $cert): ?>
                        <tr>
                            <td><?= htmlspecialchars($cert['title']) ?></td>
                            <td><?= htmlspecialchars($cert['issuer']) ?></td>
                            <td><?= $cert['date_issued'] ? date('M d, Y', strtotime($cert['date_issued'])) : '—' ?></td>
                            <td>
                                <a href="?edit=<?= $cert['id'] ?>" class="btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $cert['id'] ?>" class="btn-delete" onclick="return confirm('Delete this certificate?')" title="Delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
