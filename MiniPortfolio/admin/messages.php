<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('index.php');
}

$db = getDB();

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM messages WHERE id=?")->execute([$_GET['delete']]);
}

// Fetch all messages
$messages = $db->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Messages — Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #667eea; color: white; }
        .back-btn { color: #667eea; text-decoration: none; font-weight: bold; margin-bottom: 2rem; display: inline-block; }
        .messages-table { background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-delete { color: #dc3545; cursor: pointer; }
        .message-item { padding: 1.5rem; border-bottom: 1px solid #e5e7eb; }
        .message-item:last-child { border-bottom: none; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <span class="navbar-brand">📧 Contact Messages</span>
        </div>
    </nav>

    <div class="container py-5">
        <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

        <div class="messages-table">
            <?php if (empty($messages)): ?>
                <div class="alert alert-info m-3">No messages yet.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>From</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td><?= htmlspecialchars($msg['sender_name']) ?></td>
                                    <td><?= htmlspecialchars($msg['sender_email']) ?></td>
                                    <td><?= htmlspecialchars($msg['subject'] ?? '(No subject)') ?></td>
                                    <td><?= date('M d, Y', strtotime($msg['created_at'])) ?></td>
                                    <td>
                                        <a href="#" class="text-info" data-bs-toggle="modal" data-bs-target="#messageModal<?= $msg['id'] ?>">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="?delete=<?= $msg['id'] ?>" class="btn-delete ms-2" onclick="return confirm('Delete this message?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Message Modal -->
                                <div class="modal fade" id="messageModal<?= $msg['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><?= htmlspecialchars($msg['subject'] ?? 'Message') ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>From:</strong> <?= htmlspecialchars($msg['sender_name']) ?></p>
                                                <p><strong>Email:</strong> <?= htmlspecialchars($msg['sender_email']) ?></p>
                                                <p><strong>Date:</strong> <?= date('M d, Y H:i', strtotime($msg['created_at'])) ?></p>
                                                <hr>
                                                <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
