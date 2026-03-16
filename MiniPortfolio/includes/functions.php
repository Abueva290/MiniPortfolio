<?php
/**
 * Get database connection
 */
function getDB() {
    global $pdo;
    return $pdo;
}

/**
 * Sanitize output - prevent XSS
 */
function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Redirect with header
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}
?>
