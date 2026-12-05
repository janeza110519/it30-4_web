<?php
require_once 'includes/functions.php';

if(!empty($_SESSION['role'])) {
    if($_SESSION['role']==='admin') redirect('admin/index.php');
    if($_SESSION['role']==='manager') redirect('manager/index.php');
    redirect('app/customer/index.php');
}
redirect('login.php');
