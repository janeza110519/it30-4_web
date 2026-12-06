<?php
require_once 'auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['user_name'] ?? '');
    $username = trim($_POST['user_username'] ?? '');
    $password = $_POST['user_password'] ?? '';
    $phone = trim($_POST['user_phone'] ?? '');
    $address = trim($_POST['user_address'] ?? '');

    if (!$name || !$username || strlen($password) < 6 || !$phone || !$address) {
        
      $error = 'Please complete all fields. Password must be at least 6 characters.';

    } else {
        try {
          $stmt = $pdo->prepare(
            "INSERT INTO users (user_username,user_name,user_password,user_phone,user_address,user_role) 
            VALUES (?,?,?,?,?,'user')
          ");
          
          $stmt->execute([$username,$name,password_hash($password,PASSWORD_DEFAULT),$phone,$address]);
          log_activity($pdo, (int)$pdo->lastInsertId(), $username, 'customer_registration', 'success');

          flash('Account created. You can now log in.');
          redirect('login.php');

        } catch (PDOException $e) {
          
          $error = 'That username is already taken.';
        }
    }
}

$page_title='Customer Registration'; 
$asset_prefix=''; 
require 'includes/header.php';
?>

<div class="container auth-wrap">
    <div class="card p-4">
      <h3 class="brand mb-1">Create customer account</h3>
        <p class="muted">Book laundry services online.</p>
        
        <?php if($error): ?>
          <div class="alert alert-danger"><?=e($error)?></div>
          
          <?php endif; ?>
          
          <?php show_flash(); ?>
          
          <form method="post" class="row g-3">
            <div class="col-12">
              <label class="form-label">Full name</label>
              <input class="form-control" name="user_name" required>
            </div>

            <div class="col-12">
              <label class="form-label">Username</label>
              <input class="form-control" name="user_username" autocomplete="username" required>
            </div>
            
            <div class="col-12">
              <label class="form-label">Password</label>
              <input class="form-control" type="password" name="user_password" minlength="6" required>
            </div>
            
            <div class="col-12">
              <label class="form-label">Phone Number</label>
              <input class="form-control" type="tel" name="user_phone" required>
            </div>

            <div class="col-12">
              <label class="form-label">Address</label>
              <textarea class="form-control" name="user_address" rows="2" required></textarea>
            </div>

            <div class="col-12">
              <button class="btn btn-primary w-100">Register</button>
            </div>
        
          </form>
          <p class="mt-3 mb-0 text-center">Already registered? <a href="login.php">Log in</a></p>
    </div>
  </div>

<?php 
require 'includes/footer.php'; 
?>
