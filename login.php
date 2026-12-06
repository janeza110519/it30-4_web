<?php
require_once 'includes/functions.php'; 
$error='';

if ($_SERVER['REQUEST_METHOD']==='POST') {

    $username=trim($_POST['username']??''); 
    $password=$_POST['password']??'';
    $role=$_POST['role']??'user';
    
    $allowed_roles = ['user', 'admin', 'manager'];

    if (in_array($role, $allowed_roles, true)) {
    
    $q = $pdo->prepare(
            "SELECT *
            FROM users
            WHERE username = ?
            AND role = ?
            AND is_active = 1
            LIMIT 1
    ");

        $q->execute([$username, $role]); 
        $account=$q->fetch();
        
        if($account && password_verify($password,$account['password'])) {
            
            session_regenerate_id(true); 
            $_SESSION['role']=$account ['role']; 
            $_SESSION['account_id']=$account['user_id'];
            $_SESSION['name']=$account['full_name']; 
            
            // Record successful login
            log_activity(
                $account['user_id'],
                'User logged in',
                'success'
            );

            // Record user session
            $stmt = $pdo->prepare("
                INSERT INTO user_sessions (user_id)
                VALUES (?)
            ");

            $stmt->execute([$account['user_id']]);

            $_SESSION['session_log_id'] = $pdo->lastInsertId();

            // Redirect according to role
            if ($role === 'admin') {
                redirect('admin/index.php');
            } elseif ($role === 'manager') {
                redirect('manager/index.php');
            } else {
                redirect('app/customer/index.php');
            }

        } else {
            $error = 'Invalid username, password, or account type.';
        }

    } else {
        $error = 'Invalid account type.';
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

        <?php
        show_flash(); ?>
        
        <?php
        if($error): ?>

        <div  class="alert alert-danger">
            <?=e($error)?>
        </div>

        <?php
        endif; ?>

        <form method="post" class="vstack gap-3">
            <div>
                <label class="form-label">
                    Account type
                </label>
                <select name="role" class="form-select">
                    <option value="user">Customer</option>
                    <option value="manager">Manager</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <label class="form-label">
                    Username
                </label>
                <input class="form-control" name="username" required>
            </div>
            <div>
                <label class="form-label">
                    Password
                </label>
                <input class="form-control" 
                type="password" 
                name="password" required>
            </div>
            <button class="btn btn-primary">Login</button>
        </form>
        <p class="mt-3 mb-0 text-center">New customer? <a href="register.php">Create an account</a></p>
        <p class="small muted mt-3 mb-0">Demo staff: admin / password or manager / password</p>
    </div>
</div>

<?php

require 'includes/footer.php'; 

?>