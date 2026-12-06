<?php

require_once '../../includes/functions.php'; 
require_role('user');

$q=$pdo->prepare(
    "SELECT b.*,
    s.service_name,
    p.amount,
    p.payment_status 
    FROM bookings b 
    JOIN services s 
    ON b.service_id=s.service_id 
    LEFT JOIN payments p 
    ON p.booking_id=b.booking_id 
    WHERE b.user_id=? 
    ORDER BY b.created_at 
    DESC LIMIT 5
");

$q->execute([current_user_id()]); 
$bookings=$q->fetchAll();

$services=$pdo->query(
    "SELECT * 
    FROM services 
    WHERE is_active=1

")->fetchAll();

$page_title='Customer Dashboard'; 
$asset_prefix='../'; 
require '../../includes/header.php'; 
require 'nav.php';

?>

<div class="container py-4">
    <div class="hero mb-4">
        <h2>Welcome <?=e($_SESSION['name'])?>!</h2>
        <p class="mb-3">Your laundry, made easier. Book a service and track its progress online.</p>
        <a class="btn btn-primary" href="book.php">Book a laundry service</a>
    </div>
    <h4 class="mb-3">Available services</h4>
    <div class="row g-3 mb-4">

    <?php
    foreach($services as $s):?>

    <div class="col-md-3">
        <div class="card p-3 h-100">
            <h5><?=e($s['service_name'])?></h5>
            <p class="muted">
                <?=e($s['description'])?>
            </p>
            <strong>
                <?=money($s['price_per_kg'])?> / kg
            </strong>
        </div>
    </div>

    <?php
    endforeach;
    ?>
    </div>
    <div class="d-flex justify-content-between">
        <h4>Recent bookings</h4>
        <a href="history.php">View all</a>
    </div>
    <div class="card p-3 table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>
                        Booking
                    </th>
                    <th>
                        Services
                    </th>
                    <th>
                        Date
                    </th>
                    <th>
                        Status
                    </th>
                </tr>
            </thead>
            <tbody>

            <?php
            foreach($bookings as $b): ?>

            <tr>
                <td>
                    #<?=e($b['booking_id'])?>
                </td>
                <td>
                    <?=e($b['service_name'])?>
                </td>
                <td>
                    <?=e($b['preferred_date'])?>
                </td>
                <td>
                    <?=status_badge($b['status'])?>
                </td>
            </tr>

            <?php
            endforeach; ?>

            <?php
            if(!$bookings): ?>

            <tr>
                <td colspan="4" class="text-center muted">
                    No bookings yet.
                </td>
            </tr>

            <?php
            endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?php
require '../../includes/footer.php';
?>