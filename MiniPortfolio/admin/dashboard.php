<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Portfolio</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #667eea; color: white; }
        .navbar-brand { color: white !important; font-weight: bold; }
        .logout-btn { color: white; text-decoration: none; }
        .admin-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .admin-card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease; }
        .admin-card:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.15); }
        .admin-card i { font-size: 3rem; color: #667eea; margin-bottom: 1rem; }
        .admin-card a { color: #667eea; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <span class="navbar-brand">📊 Admin Dashboard</span>
            <a href="index.php?logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="mb-4">Welcome to Admin Panel</h1>
        <p class="text-muted">Manage your portfolio content here.</p>

        <div class="admin-grid">
            <div class="admin-card">
                <i class="fas fa-briefcase"></i>
                <h5>Projects</h5>
                <p class="text-muted">Add, edit, or delete projects</p>
                <a href="projects.php">Manage →</a>
            </div>

            <div class="admin-card">
                <i class="fas fa-star"></i>
                <h5>Skills</h5>
                <p class="text-muted">Add, edit, or delete skills</p>
                <a href="skills.php">Manage →</a>
            </div>

            <div class="admin-card">
                <i class="fas fa-briefcase"></i>
                <h5>Experience</h5>
                <p class="text-muted">Add, edit, or delete work experience</p>
                <a href="experience.php">Manage →</a>
            </div>

            <div class="admin-card">
                <i class="fas fa-certificate"></i>
                <h5>Certificates</h5>
                <p class="text-muted">Add, edit, or delete certificates</p>
                <a href="certificates.php">Manage →</a>
            </div>

            <div class="admin-card">
                <i class="fas fa-envelope"></i>
                <h5>Messages</h5>
                <p class="text-muted">View contact messages</p>
                <a href="messages.php">View →</a>
            </div>

            <div class="admin-card">
                <i class="fas fa-user"></i>
                <h5>Profile</h5>
                <p class="text-muted">Edit your profile info</p>
                <a href="profile.php">Edit →</a>
            </div>
        </div>
    </div>
</body>
</html>
