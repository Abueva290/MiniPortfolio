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
    $db->prepare("DELETE FROM projects WHERE id=?")->execute([$_GET['delete']]);
    setFlash('success', 'Project deleted!');
    redirect('projects.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_project'])) {
    $id = $_POST['id'] ?? null;
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $tech_stack = $_POST['tech_stack'] ?? '';
    $github_url = $_POST['github_url'] ?? '';
    $live_url = $_POST['live_url'] ?? '';
    $status = $_POST['status'] ?? 'active';

    if ($title && $description) {
        if ($id) {
            $db->prepare("UPDATE projects SET title=?, description=?, tech_stack=?, github_url=?, live_url=?, status=? WHERE id=?")->execute([$title, $description, $tech_stack, $github_url, $live_url, $status, $id]);
            setFlash('success', 'Project updated!');
        } else {
            $db->prepare("INSERT INTO projects (title, description, tech_stack, github_url, live_url, status) VALUES (?,?,?,?,?,?)")->execute([$title, $description, $tech_stack, $github_url, $live_url, $status]);
            setFlash('success', 'Project added!');
        }
        redirect('projects.php');
    }
}

$edit_project = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM projects WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_project = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all projects
$projects = $db->query("SELECT * FROM projects ORDER BY display_order")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects — Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #667eea; color: white; }
        .back-btn { color: #667eea; text-decoration: none; font-weight: bold; margin-bottom: 2rem; display: inline-block; }
        .form-card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .projects-table { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-edit { color: #ffc107; }
        .btn-delete { color: #dc3545; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <span class="navbar-brand">💼 Manage Projects</span>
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
            <h5><?= $edit_project ? 'Edit Project' : 'Add New Project' ?></h5>
            <form method="POST">
                <?php if ($edit_project): ?>
                    <input type="hidden" name="id" value="<?= $edit_project['id'] ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label">Project Title *</label>
                    <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($edit_project['title'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="description" rows="4" required><?= htmlspecialchars($edit_project['description'] ?? '') ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tech Stack (comma-separated)</label>
                        <input type="text" class="form-control" name="tech_stack" placeholder="HTML, CSS, JavaScript" value="<?= htmlspecialchars($edit_project['tech_stack'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control" name="status">
                            <option value="active" <?= ($edit_project['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= ($edit_project['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">GitHub URL</label>
                        <input type="url" class="form-control" name="github_url" value="<?= htmlspecialchars($edit_project['github_url'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Live URL</label>
                        <input type="url" class="form-control" name="live_url" value="<?= htmlspecialchars($edit_project['live_url'] ?? '') ?>">
                    </div>
                </div>
                <button type="submit" name="save_project" class="btn btn-primary"><i class="fas fa-save"></i> Save Project</button>
                <?php if ($edit_project): ?>
                    <a href="projects.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="projects-table">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Tech Stack</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?= htmlspecialchars($project['title']) ?></td>
                            <td><?= htmlspecialchars($project['tech_stack']) ?></td>
                            <td><span class="badge bg-<?= $project['status'] === 'active' ? 'success' : 'danger' ?>"><?= ucfirst($project['status']) ?></span></td>
                            <td>
                                <a href="?edit=<?= $project['id'] ?>" class="btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $project['id'] ?>" class="btn-delete" onclick="return confirm('Delete this project?')" title="Delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
