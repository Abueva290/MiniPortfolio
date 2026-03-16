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
    $db->prepare("DELETE FROM skills WHERE id=?")->execute([$_GET['delete']]);
    setFlash('success', 'Skill deleted!');
    redirect('skills.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_skill'])) {
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $proficiency = $_POST['proficiency'] ?? 50;

    if ($name && $category) {
        if ($id) {
            $db->prepare("UPDATE skills SET name=?, category=?, proficiency=? WHERE id=?")->execute([$name, $category, $proficiency, $id]);
            setFlash('success', 'Skill updated!');
        } else {
            $db->prepare("INSERT INTO skills (name, category, proficiency) VALUES (?,?,?)")->execute([$name, $category, $proficiency]);
            setFlash('success', 'Skill added!');
        }
        redirect('skills.php');
    }
}

$edit_skill = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_skill = $db->prepare("SELECT * FROM skills WHERE id=?")->execute([$_GET['edit']]) ? $db->prepare("SELECT * FROM skills WHERE id=?")->fetchAll(PDO::FETCH_ASSOC)[0] : null;
}

// Fetch all skills
$skills = $db->query("SELECT * FROM skills ORDER BY category, display_order")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills — Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #667eea; color: white; }
        .back-btn { color: #667eea; text-decoration: none; font-weight: bold; margin-bottom: 2rem; display: inline-block; }
        .form-card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .skills-table { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-edit { color: #ffc107; }
        .btn-delete { color: #dc3545; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <span class="navbar-brand">⭐ Manage Skills</span>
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
            <h5><?= $edit_skill ? 'Edit Skill' : 'Add New Skill' ?></h5>
            <form method="POST">
                <?php if ($edit_skill): ?>
                    <input type="hidden" name="id" value="<?= $edit_skill['id'] ?>">
                <?php endif; ?>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Skill Name *</label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($edit_skill['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Category *</label>
                        <input type="text" class="form-control" name="category" value="<?= htmlspecialchars($edit_skill['category'] ?? '') ?>" placeholder="Frontend, Backend, Tools" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Proficiency (0-100) *</label>
                        <input type="number" class="form-control" name="proficiency" min="0" max="100" value="<?= $edit_skill['proficiency'] ?? 50 ?>" required>
                    </div>
                </div>
                <button type="submit" name="save_skill" class="btn btn-primary"><i class="fas fa-save"></i> Save Skill</button>
                <?php if ($edit_skill): ?>
                    <a href="skills.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="skills-table">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Proficiency</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($skills as $skill): ?>
                        <tr>
                            <td><?= htmlspecialchars($skill['name']) ?></td>
                            <td><?= htmlspecialchars($skill['category']) ?></td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar" style="width: <?= $skill['proficiency'] ?>%"><?= $skill['proficiency'] ?>%</div>
                                </div>
                            </td>
                            <td>
                                <a href="?edit=<?= $skill['id'] ?>" class="btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $skill['id'] ?>" class="btn-delete" onclick="return confirm('Delete this skill?')" title="Delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
