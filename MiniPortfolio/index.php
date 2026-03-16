<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$db = getDB();

// Fetch profile
$profile = $db->query("SELECT * FROM profile LIMIT 1")->fetch();

// Fetch projects
$projects = $db->query("SELECT * FROM projects WHERE status='active' ORDER BY display_order ASC")->fetchAll();

// Fetch certificates
$certificates = $db->query("SELECT * FROM certificates ORDER BY display_order ASC")->fetchAll();

// Fetch skills grouped by category
$skills = $db->query("SELECT * FROM skills ORDER BY category, display_order")->fetchAll();
$skillsByCategory = [];
foreach ($skills as $skill) {
    $skillsByCategory[$skill['category']][] = $skill;
}

// Fetch experience
$experience = $db->query("SELECT * FROM experience ORDER BY display_order ASC")->fetchAll();

// Handle contact form
$flash = getFlash();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $msg     = sanitize($_POST['message'] ?? '');

    if ($name && $email && $msg) {
        $stmt = $db->prepare("INSERT INTO messages (sender_name, sender_email, subject, message) VALUES (?,?,?,?)");
        $stmt->execute([$name, $email, $subject, $msg]);
        setFlash('success', 'Message sent! I will get back to you soon.');
    } else {
        setFlash('error', 'Please fill in all required fields.');
    }
    redirect('index.php#contact');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['full_name'] ?? 'Portfolio') ?> — Portfolio</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#home"><strong><?= htmlspecialchars($profile['full_name'] ?? 'Portfolio') ?></strong></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#education">Education</a></li>
                    <li class="nav-item"><a class="nav-link" href="#certificates">Certificates</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center gap-4">
                <div class="col-lg-6">
                    <h1 class="hero-title">Hi, I'm <?= htmlspecialchars($profile['full_name'] ?? 'There') ?>! 👋</h1>
                    <h2 class="hero-subtitle"><?= htmlspecialchars($profile['tagline'] ?? 'Web Developer') ?></h2>
                    <p class="hero-description">
                        <?= htmlspecialchars($profile['bio'] ?? 'I am a second-year Bachelor of Science in Information Technology (BSIT) student at the University of Mindanao who is beginning my journey in web development. I am passionate about learning new technologies and continuously improving my skills step by step. Currently, I am focusing on developing my knowledge in HTML and CSS, understanding how websites are structured, and practicing regularly to strengthen my abilities. My goal is to grow as a developer and eventually create projects that can make a meaningful impact..') ?>
                    </p>
                    <div class="hero-cta">
                        <a href="#contact" class="btn-primary">Get In Touch</a>
                        <a href="#projects" class="btn-outline">View My Work</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <?php if ($profile['profile_image'] && file_exists('assets/img/' . $profile['profile_image'])): ?>
                        <img src="assets/img/<?= htmlspecialchars($profile['profile_image']) ?>" alt="<?= htmlspecialchars($profile['full_name']) ?>" class="profile-img">
                    <?php else: ?>
                        <img src="assets/img/Abueva.jpg" alt="<?= htmlspecialchars($profile['full_name']) ?>" class="profile-img">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills-section">
        <div class="container">
            <h2 class="section-title">Skills</h2>
            <p class="section-description">Technologies and tools I work with in web development.</p>
            <div class="skills-grid">
                <?php foreach ($skills as $skill): 
                    // Map skill names to possible image filenames
                    $skillName = strtolower($skill['name']);
                    $possibleImageNames = [
                        $skillName . '.png',
                        $skillName . '.jpg',
                        str_replace(' ', '-', $skillName) . '.png',
                        str_replace(' ', '-', $skillName) . '.jpg'
                    ];
                    
                    $skillImagePath = null;
                    $skillImageDir = 'assets/img/';
                    
                    foreach ($possibleImageNames as $imageName) {
                        $fullPath = $skillImageDir . $imageName;
                        if (file_exists($fullPath)) {
                            $skillImagePath = $fullPath;
                            break;
                        }
                    }
                ?>
                <div class="skill-card">
                    <?php if ($skillImagePath): ?>
                        <img src="<?= htmlspecialchars($skillImagePath) ?>" alt="<?= htmlspecialchars($skill['name']) ?>" class="skill-image">
                    <?php else: ?>
                        <i class="fab fa-<?= strtolower(str_replace(['HTML', 'CSS', 'JavaScript', 'MySQL', 'Git', 'PHP', 'Bootstrap', 'VS Code', 'GitHub'], ['html5', 'css3-alt', 'js-square', 'database', 'git-alt', 'php', 'bootstrap', 'file-code', 'github'], $skill['name'])) ?> skill-icon"></i>
                    <?php endif; ?>
                    <h5><?= htmlspecialchars($skill['name']) ?></h5>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section id="education" class="education-section">
        <div class="container">
            <h2 class="section-title">Education</h2>
            <p class="section-description">My educational background and learning journey.</p>
            <div class="education-grid">
                <div class="education-card">
                    <div class="education-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h5>IT Student</h5>
                    <p class="education-school">Information Technology Program</p>
                    <p class="education-date">Currently Pursuing</p>
                    <p>Pursuing a degree in Information Technology with focus on web development and database management.</p>
                </div>
                <div class="education-card">
                    <div class="education-icon">
                        <i class="fas fa-school"></i>
                    </div>
                    <h5>Senior High School</h5>
                    <p class="education-school">Science, Technology, Engineering & Math</p>
                    <p class="education-date">2022 – 2024</p>
                    <p>Completed senior high school with focus on STEM and computing fundamentals.</p>
                </div>
                <div class="education-card">
                    <div class="education-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h5>Junior High School</h5>
                    <p class="education-school">General Education</p>
                    <p class="education-date">2018 – 2022</p>
                    <p>Completed junior high school, building foundational knowledge in academics.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Certificates Section -->
    <section id="certificates" class="certificates-section">
        <div class="container">
            <h2 class="section-title">Certificates</h2>
            <p class="section-description">Professional certifications and completed courses.</p>
            <div class="certificates-grid">
                <?php foreach ($certificates as $cert): ?>
                <div class="certificate-card">
                    <div class="certificate-header">
                        <h5 class="certificate-title"><?= htmlspecialchars($cert['title']) ?></h5>
                        <p class="certificate-issuer">
                            <i class="fas fa-university"></i> <?= htmlspecialchars($cert['issuer']) ?>
                        </p>
                    </div>
                    <?php if ($cert['date_issued']): ?>
                        <p class="certificate-date">
                            <i class="fas fa-calendar-alt"></i> 
                            <?= date('M d, Y', strtotime($cert['date_issued'])) ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($cert['description']): ?>
                        <p class="certificate-description"><?= htmlspecialchars($cert['description']) ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php if (empty($certificates)): ?>
                    <p class="text-muted text-center">No certificates added yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title">Let's Connect!</h2>
            <p class="section-description">Feel free to reach out through any of these platforms. I'd love to hear from you!</p>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> text-center mb-4" role="alert">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <div class="row gap-4">
                <div class="col-lg-6">
                    <h5 class="mb-4">Contact Information</h5>
                    <?php if ($profile['email']): ?>
                        <p><i class="fas fa-envelope text-primary me-2"></i> <strong>Email:</strong> <?= htmlspecialchars($profile['email']) ?></p>
                    <?php endif; ?>
                    <?php if ($profile['phone']): ?>
                        <p><i class="fas fa-phone text-primary me-2"></i> <strong>Phone:</strong> <?= htmlspecialchars($profile['phone']) ?></p>
                    <?php endif; ?>
                    <?php if ($profile['location']): ?>
                        <p><i class="fas fa-map-marker-alt text-primary me-2"></i> <strong>Location:</strong> <?= htmlspecialchars($profile['location']) ?></p>
                    <?php endif; ?>
                    <div class="d-flex gap-3 mt-4">
                        <?php if ($profile['github_url']): ?>
                            <a href="<?= htmlspecialchars($profile['github_url']) ?>" target="_blank" class="text-decoration-none text-primary fs-5"><i class="fab fa-github"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h5 class="mb-4">Send a Message</h5>
                    <form method="POST" action="#contact">
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" name="contact_submit" class="btn-primary"><i class="fas fa-paper-plane"></i> Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 <?= htmlspecialchars($profile['full_name'] ?? 'Your Name') ?>. All rights reserved. Built with <i class="fas fa-heart"></i></p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
