<?php
function checkSession() {
    if (!isset($_SESSION['admin'])) {
        header('Location: admin-login.php');
        exit;
    }
    
    // Session timeout (30 minutes)
    if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > 1800) {
        session_destroy();
        header('Location: admin-login.php?timeout=1');
        exit;
    }
    
    $_SESSION['login_time'] = time();
}

function generateCSRF() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRF($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
?>