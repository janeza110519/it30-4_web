<?php

require_once '../../includes/functions.php';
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
$asset_prefix='../';
require '../../includes/header.php';
require 'nav.php';

?>

<h3>Reports</h3>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-4">
            <div class="muted">
                Total bookings
            </div>

            <h2>
                <?=$total?>
            </h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <div class="muted">
                Completed bookings
            </div>
            <h2>><?=$completed?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <div class="muted">
                Paid revenue
            </div>
            <h2><?=money($revenue)?></h2>
        </div>
    </div>
</div>
<p class="muted mt-3">
    Revenue includes bookings marked as Paid by a manager.
</p>

<?php
require 'end.php'; ?>
