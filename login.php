<?php
require_once __DIR__ . '/auth.php';


$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['user_username'] ?? '');
    $password = $_POST['user_password'] ?? '';
    $role = $_POST['user_role'] ?? 'user';

    if (in_array($role, ['user', 'manager', 'admin'], true)) {

        $stmt = $pdo->prepare(
            'SELECT * FROM users WHERE user_username = ? AND user_role = ?'
        );
        $stmt->execute([$username, $role]);
        $account = $stmt->fetch();

        if (!$account) {

            // Customer-specific alert
            if ($role === 'user') {
                $error = 'No account found. Please create an account first.';
            } else {
                $error = 'Invalid username, password, or account type.';
            }

        } elseif (!password_verify($password, $account['user_password'])) {

            $error = 'Invalid username, password, or account type.';

        } else {

            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$account['user_id'];
            $_SESSION['user_email'] = $account['user_username'];
            $_SESSION['user_name'] = $account['user_name'];
            $_SESSION['user_role'] = $account['user_role'];
            $_SESSION['session_id'] = session_id();

            $stmt = $pdo->prepare(
                'INSERT INTO user_sessions (session_id, user_id, session_start)
                 VALUES (?, ?, NOW())'
            );
            $stmt->execute([
                $_SESSION['session_id'],
                $account['user_id']
            ]);

            log_activity(
                $pdo,
                $account['user_id'],
                $account['user_username'],
                'login',
                'success'
            );

            if ($role === 'admin') {
                redirect('app/admin/index.php');
            }

            if ($role === 'manager') {
                redirect('app/manager/index.php');
            }

            redirect('app/users/index.php');
        }
    }

    // Record failed login
    if ($error !== '') {
        log_activity($pdo, null, $username, 'login', 'failed');
    }
}

$page_title = 'Login'; 
$asset_prefix = ''; 
require 'includes/header.php';
?>

<div class="container auth-wrap">
    <div class="card p-4">

        <h3 class="brand">Laundry Booking System</h3>
        <p class="muted">Sign in to continue.</p>
        
        <?php show_flash(); ?>
        
        <?php if($error): ?>
            
            <div class="alert alert-danger"><?=e($error)?>
        </div>
        
        <?php endif; ?>
        
        <form method="post" class="vstack gap-3">
            <div>
                <label class="form-label">Account type</label>
                <select name="user_role" class="form-select">
                    <option value="user">Customer</option>
                    <option value="manager">Manager</option>
                <option value="admin">Admin</option>
                </select>
            </div>
            
            <div>
                <label class="form-label">Username</label>
                <input class="form-control" type="text" name="user_username" autocomplete="username" required>
            </div>
            <div>
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="user_password" required>
            </div>
            
            <button class="btn btn-primary">Login</button>

        </form>
        
        <p class="mt-3 mb-0 text-center">New customer? <a href="register.php">Create an account</a></p>
    </div>
</div>

<?php 

require 'includes/footer.php'; 

?>
