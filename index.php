<?php
require_once __DIR__ . '/auth.php';

if (empty($_SESSION['user_role'])) redirect('login.php');
if ($_SESSION['user_role'] === 'admin') redirect('app/admin/index.php');
if ($_SESSION['user_role'] === 'manager') redirect('app/manager/index.php');
redirect('app/users/index.php');
