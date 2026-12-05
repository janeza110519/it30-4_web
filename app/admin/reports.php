<?php

require_once '../includes/functions.php';
require_role('admin');

$total=$pdo->query(
    'SELECT COUNT(*)
     FROM bookings

')->fetchColumn();

$completed=$pdo->query(
    "SELECT COUNT(*) 
    FROM bookings 
    WHERE status='Completed'

")->fetchColumn();

$revenue=$pdo->query(
    "SELECT COALESCE(SUM(amount),0) 
    FROM payments 
    WHERE payment_status='Paid'

")->fetchColumn();

$page_title='Reports';
$asset_prefix='../';require '../includes/header.php';
require 'nav.php';

?>
