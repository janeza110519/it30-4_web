<?php
require_once 'auth.php';

if (!empty($_SESSION['user_id'])) {
    close_user_session($pdo);
    log_activity($pdo, current_user_id(), $_SESSION['user_email'] ?? '', 'logout', 'success');
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time()-42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

session_destroy();
header('Location: login.php');
exit;
