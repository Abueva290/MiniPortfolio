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
    $db->prepare("DELETE FROM experience WHERE id=?")->execute([$_GET['delete']]);
    setFlash('success', 'Experience deleted!');
    redirect('experience.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_experience'])) {
    $id = $_POST['id'] ?? null;
    $job_title = $_POST['job_title'] ?? '';
    $company = $_POST['company'] ?? '';
    $location = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $is_current = isset($_POST['is_current']) ? 1 : 0;

    if ($job_title && $company && $start_date) {
        if ($id) {
            $db->prepare("UPDATE experience SET job_title=?, company=?, location=?, description=?, start_date=?, end_date=?, is_current=? WHERE id=?")->execute([$job_title, $company, $location, $description, $start_date, $end_date, $is_current, $id]);
            setFlash('success', 'Experience updated!');
        } else {
            $db->prepare("INSERT INTO experience (job_title, company, location, description, start_date, end_date, is_current) VALUES (?,?,?,?,?,?,?)")->execute([$job_title, $company, $location, $description, $start_date, $end_date, $is_current]);
            setFlash('success', 'Experience added!');
        }
        redirect('experience.php');
    }
}

$edit_exp = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM experience WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_exp = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all experience
$experiences = $db->query("SELECT * FROM experience ORDER BY start_date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Experience — Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #667eea; color: white; }
        .back-btn { color: #667eea; text-decoration: none; font-weight: bold; margin-bottom: 2rem; display: inline-block; }
        .form-card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .exp-table { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-edit { color: #ffc107; }
        .btn-delete { color: #dc3545; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <span class="navbar-brand">💼 Manage Experience</span>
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
            <h5><?= $edit_exp ? 'Edit Experience' : 'Add New Experience' ?></h5>
            <form method="POST">
                <?php if ($edit_exp): ?>
                    <input type="hidden" name="id" value="<?= $edit_exp['id'] ?>">
                <?php endif; ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Job Title *</label>
                        <input type="text" class="form-control" name="job_title" value="<?= htmlspecialchars($edit_exp['job_title'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company *</label>
                        <input type="text" class="form-control" name="company" value="<?= htmlspecialchars($edit_exp['company'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control" name="location" value="<?= htmlspecialchars($edit_exp['location'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="is_current" id="is_current" <?= ($edit_exp['is_current'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_current">Currently Working Here</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Date *</label>
                        <input type="date" class="form-control" name="start_date" value="<?= htmlspecialchars($edit_exp['start_date'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date" class="form-control" name="end_date" value="<?= htmlspecialchars($edit_exp['end_date'] ?? '') ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($edit_exp['description'] ?? '') ?></textarea>
                </div>
                <button type="submit" name="save_experience" class="btn btn-primary"><i class="fas fa-save"></i> Save Experience</button>
                <?php if ($edit_exp): ?>
                    <a href="experience.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="exp-table">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Period</th>
                        <th>Current</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($experiences as $exp): ?>
                        <tr>
                            <td><?= htmlspecialchars($exp['job_title']) ?></td>
                            <td><?= htmlspecialchars($exp['company']) ?></td>
                            <td>
                                <?= date('M Y', strtotime($exp['start_date'])) ?> — 
                                <?= $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : 'Present' ?>
                            </td>
                            <td><?= $exp['is_current'] ? '<span class="badge bg-success">Yes</span>' : '' ?></td>
                            <td>
                                <a href="?edit=<?= $exp['id'] ?>" class="btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $exp['id'] ?>" class="btn-delete" onclick="return confirm('Delete this experience?')" title="Delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
