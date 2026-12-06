<?php

require_once __DIR__ . '/../../includes/functions.php';

require_role('admin');

$counts = [
    'Customers' => $pdo->query(
        'SELECT COUNT(*) FROM users'
    )->fetchColumn(),

    'Managers' => $pdo->query(
        'SELECT COUNT(*) FROM managers'
    )->fetchColumn(),

    'Bookings' => $pdo->query(
        'SELECT COUNT(*) FROM bookings'
    )->fetchColumn(),

    'Completed' => $pdo->query(
        "SELECT COUNT(*) FROM bookings
         WHERE status = 'Completed'"
    )->fetchColumn(),

    'Pending' => $pdo->query(
        "SELECT COUNT(*) FROM bookings
         WHERE status = 'Pending'"
    )->fetchColumn()
];

$rows = $pdo->query(
    "SELECT
        b.*,
        u.full_name,
        u.phone,
        s.service_name,
        p.amount,
        p.payment_status
    FROM bookings b
    JOIN users u ON u.user_id = b.user_id
    JOIN services s ON s.service_id = b.service_id
    LEFT JOIN payments p ON p.booking_id = b.booking_id
    ORDER BY b.created_at DESC
")->fetchAll();

$page_title = 'Admin Dashboard';
$asset_prefix = '../';

require '../../includes/header.php';
require 'nav.php';

?>


<h3>Dashboard</h3>

<?php

show_flash();

?>

<div class="row g-3 mb-4">
    <?php
    foreach($counts as $label=>$num):?>
    <div class="col-6 col-lg">
        <div class="card card-stat p-3">
            <div class="muted">
                <?=e($label)?>
            </div>
            <h3>
                <?=$num?>
            </h3>
        </div>
    </div>

    <?php
    endforeach;
    ?>
</div>

<h4>All Bookings</h4>
<div class="card p-3 table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>
                    ID
                </th>
                <th>
                    Customer
                </th>
                <th>
                    Phone
                </th>
                <th>
                    Service
                </th>
                <th>
                    Weight
                </th>
                <th>
                    Date
                </th>
                <th>
                    Amount
                </th>
                <th>
                    Payment
                </th>
                <th>
                    Status
                </th>
            </tr>
        </thead>
        <tbody>
            
        <?php
        foreach($rows as $b):?>
        <tr>
            <td>
                #<?=$b['booking_id']?>
            </td>
            <td>
                <?=e($b['full_name'])?>
            </td>
            <td>
                <?=e($b['phone'])?>
            </td>
            <td>
                <?=e($b['service_name'])?>
            </td>
            <td>
                <?=$b['weight_kg']?> kg
            </td>
            <td>
                <?=$b['preferred_date']?>
            </td>
            <td>
                <?=money($b['amount'])?>
            </td>
            <td>
                <?=e($b['payment_status'])?>
            </td>
            <td>
                <?=status_badge($b['status'])?>
            </td>
        </tr>

        <?php
        endforeach;?>

        <?php
        if($rows):?>
        <tr>
            <td colspan="9">No bookings yet.</td>
        </tr>

        <?php
        endif;?>
        </tbody>
    </table>
</div>

<?php require 'end.php'; ?>
