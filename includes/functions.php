
<?php
require_once __DIR__ . '/config.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header("Location: $path");
    exit;
}

function require_role($role) {
    if (empty($_SESSION['role']) || $_SESSION['role'] !== $role) {
        redirect('../login.php');
    }
}

function require_login() {
    if (empty($_SESSION['role'])) {
        redirect('../login.php');
    }
}

function current_user_id() {
    return (int)($_SESSION['account_id'] ?? 0);
}

function flash($message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);

        echo '<div class="alert alert-' .
            e($f['type']) . '">' .
            e($f['message']) . '</div>';
    }
}

function money($amount) {
    return '₱' . number_format((float)$amount, 2);
}

function status_badge($status) {
    $class = [
        'Pending' => 'warning',
        'Confirmed' => 'info',
        'Processing' => 'primary',
        'Ready for Pickup' => 'success',
        'Completed' => 'success',
        'Cancelled' => 'danger'
    ][$status] ?? 'secondary';

    return '<span class="badge text-bg-' .
        $class . '">' . e($status) . '</span>';
}
