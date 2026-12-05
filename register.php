<?php

require_once 'includes/functions.php';
$error='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['full_name']??''); 
  $username=trim($_POST['username']??'');
  $email=trim($_POST['email']??''); 
  $phone=trim($_POST['phone']??'');
  $address=trim($_POST['address']??''); 
  $password=$_POST['password']??'';
  
  if (!$name||!$username||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$phone||!$address||strlen($password)<6) {
    
    $error='Complete all fields. Use a valid email and a password of at least 6 characters.';
  } else {
    try {
      $q=$pdo->prepare(
        'INSERT INTO users(full_name,
            username,
            email,
            phone,
            address,
            password) 
        VALUES(?,?,?,?,?,?)');
        
        $q->execute([$name,$username,$email,$phone,$address,password_hash($password,PASSWORD_DEFAULT)]);
        flash('Account created. You can now log in.'); 
        
        redirect('login.php');
    } catch(PDOException $ex) { 
        $error='Username or email is already registered.'; 
    }
  }
}