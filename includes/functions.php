<?php
require_once __DIR__ . '/../includes/config.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); 
}

function redirect($path) { 
    header('Location: ' . $path); 
    exit; 
}

function current_user_id() {
    return (int)($_SESSION['user_id'] ?? 0); 
}

function require_role($role) {
    if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        redirect('../../login.php');
    }
}

function require_login() {
    if (empty($_SESSION['user_role'])) 
        redirect('../login.php');
}

function log_activity(
    $pdo, 
    $userId, 
    $email, 
    $action, 
    $status='success') {
        
        $stmt = $pdo->prepare(
            'INSERT INTO activity_logs (user_id, user_email, activity_log_action, activity_log_status) 
            VALUES (?, ?, ?, ?)
        ');
        
        $stmt->execute([$userId ?: null, $email ?: 'Unknown', $action, $status]);
}

function close_user_session($pdo) {
    if (!empty($_SESSION['session_id'])) {
        
        $stmt = $pdo->prepare(
            'UPDATE user_sessions
            SET session_end = 
            NOW(),
                session_duration = TIMESTAMPDIFF(SECOND, session_start, NOW())
            WHERE session_id = ? 
            AND session_end 
            IS NULL
        ');
        
        $stmt->execute([$_SESSION['session_id']]);
    }
}

function flash($message, $type='success') {
    
    $_SESSION['flash'] = ['message'=>$message, 'type'=>$type];
}

function show_flash() {
    
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; 
        unset($_SESSION['flash']);
        echo '<div class="alert alert-'.e($f['type']).'">'.e($f['message']).'</div>';
    }
}

function money($amount) { 
    return '₱'.number_format((float)$amount, 2); 
}

function status_badge($status) {
    $class = [
        'Pending'=>'warning',
        'Confirmed'=>'info',
        'Processing'=>'primary',
        'Ready for Pickup'=>'success',
        'Completed'=>'success',
        'Cancelled'=>'danger']
        [$status] ?? 'secondary';
    return '<span class="badge text-bg-'.$class.'">'.e($status).'</span>';
}
