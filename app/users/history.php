<?php
require_once '../../includes/functions.php'; 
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
$asset_prefix='../'; 
require '../../includes/header.php'; 
require 'nav.php';
?>

<div class="container py-4">
    <h3>My bookings</h3>

    <?php
    show_flash();?>

    <div class="card p-3 table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>
                        #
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
                        Option
                    </th>
                    <th>
                        Total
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
                    <?=$b['booking_id']?>
                </td>
                <td>
                    <?=e($b['service_name'])?>
                </td>
                <td>
                    <?=e($b['weight_kg'])?> kg
                </td>
                <td>
                    <?=e($b['preferred_date'])?>
                </td>
                <td>
                    <?=e($b['fulfillment'])?>
                </td>
                <td>
                    <td><?=money($b['amount'])?>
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
            if(!$rows):?>
            
            <tr>
                <td colspan="8" class="text-center muted">No booking records found.</td>
            </tr>

            <?php
            endif;?>
            </tbody>
        </table>
    </div>
</div>

<?php
require '../../includes/footer.php'; ?>