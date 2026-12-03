<?php
require_once 'includes/functions.php';

$errors='';

if($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['full_name']??'');
    $username=trim($_POST['username']??'');
    $email=trim($_POST['email']??'');
    $phone=trim($_POST['phone']??'');
    $address=trim($_POST['address']??'');
    $password=$_POST['password']??'';

    if(!$name || !$username || !filter_var($email,FILTER_VALIDATE_EMAIL) || !$phone || !$address || strlen($password)<6) {
        $errors='Complete all fields. Use a valid email and a password of at least 6 characters.';
    } else {
      try {
            $q=$pdo->prepare(
                'INSERT INTO users (full_name,
                    username,
                    email,
                    phone,
                    address,
                    password)
                VALUES(?,?,?,?,?,?)
            ');

            $q->execute(
                [$name,
                $username,
                $email,
                $phone,
                $address,
                $password_hash
                ($password,
                PASSWORD_DEFAULT)]
            );

            flash('Account created. You can now log in.');
            redirect('login.php');
        } catch(PDOException $ex) {
            $errors='Username or email is already registered.';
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

<?php
if($error): ?>

<div class="alert alert-danger">
    <?=e($error)?>
</div>

<?php
endif; ?>

<?php
show_flash(); ?>

<form method="post" class="row g-3">
    <div class="col-12">
        <label class="form-label">Full name</label>
        <input class="form-control" name="full_name" required>
    </div>
    <div class="col md-6">
        <label class="form-label">Username</label>
        <input class="for-control" name="username" required>
    </div>
    <div class="col md-6">
        <label class="form-label">Email</label>
        <input class="for-control" name="email" required>
    </div>
    <div class="col md-6">
        <label class="form-label">Phone</label>
        <input class="for-control" name="phone" required>
    </div>
    <div class="col md-6">
        <label class="form-label">Password</label>
        <input class="for-control" type="password" name="password" minlength="6" required>
    </div>
    <div class="col md-6">
        <label class="form-label">Address</label>
        <textarea class="form-control" name="address" required></textarea>
    </div>
    <div class="col-12">
        <button class="btn btn-primary w-100">Register</button>
    </div>
</form>
<p class="mt-3 mb-0 text-center">Already registered? <a href="login.php"Log in></a></p>
    </div>
</div>

<?php

require 'includes/footer.php';

?>