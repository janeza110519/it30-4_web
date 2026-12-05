<?php
require_once '../includes/functions.php'; 
require_role('user');

$q=$pdo->prepare(
    "SELECT 
        b.*,
        s.service_name,
        p.amount,
        p.payment_status 
    FROM bookings b 
    JOIN services s 
    ON s.service_id=b.service_id 
    LEFT JOIN payments p 
    ON p.booking_id=b.booking_id 
    WHERE b.user_id=? 
    ORDER BY b.created_at 
    DESC
");

$q->execute([current_user_id()]); 
$rows=$q->fetchAll();

$page_title='Booking History'; 
$asset_prefix='../'; require '../includes/header.php'; 
require 'nav.php';
?>