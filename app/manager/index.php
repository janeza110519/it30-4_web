
<?php

require_once __DIR__ . '/../includes/functions.php';

require_role('manager');

$error = '';

$allowed = [
    'Confirmed',
    'Processing',
    'Ready for Pickup',
    'Completed',
    'Cancelled'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bid = (int)($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $payment = $_POST['payment_status'] ?? 'Unpaid';

    if (
        in_array($status, array_merge(['Pending'], $allowed), true) &&
        in_array($payment, ['Paid', 'Unpaid'], true)
    ) {

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'UPDATE bookings SET status = ? WHERE booking_id = ?'
            );
            $stmt->execute([$status, $bid]);

            $stmt = $pdo->prepare(
                'UPDATE payments SET payment_status = ? WHERE booking_id = ?'
            );
            $stmt->execute([$payment, $bid]);

            $pdo->commit();

            flash('Booking and payment updated.');
            redirect('index.php');

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = 'Unable to update booking.';
        }

    } else {
        $error = 'Invalid update.';
    }
}

$counts=['New Bookings'=>$pdo->query("SELECT COUNT(*)
    FROM bookings
    WHERE status='Pending'")

->fetchColumn(),'Ongoing'

=>$pdo->query("SELECT COUNT(*)
    FROM bookings
    WHERE status IN ('Confirmed','Processing','Ready for Pickup')")

->fetchColumn(),'Completed'
=>$pdo->query("SELECT COUNT(*)
    FROM bookings
    WHERE Status='Completed'")

->fetchColumn()];

$rows = $pdo->query("
    SELECT
        b.*,
        u.full_name,
        u.phone,
        u.address,
        s.service_name,
        p.amount,
        p.payment_status
    FROM bookings b
    JOIN users u ON u.user_id = b.user_id
    JOIN services s ON s.service_id = b.service_id
    LEFT JOIN payments p ON p.booking_id = b.booking_id
    ORDER BY b.created_at DESC
")->fetchAll();

$page_title='Manager Dashboard';

$asset_prefix='../';require '../includes/header.php';

?>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar">
            <h5 class="brand px-2">Manager Panel</h5>
            <a href="index.php">Laundry Operations
                <a href="../logout.php">Logout</a>
            </a>
        </aside>
        <main class="col-md-10 content">

        <h3>Daily Laundry Operations</h3>

        <?php
        show_flash(); ?>

        <?php
        if($error):?>

        <div class="alert alert_danger"><?=e($error)?>
        </div>

        <?php
        endif;?>

        <div class="row g-3 mb-4">
        
        <?php

        foreach($counts as $label=>$n):?>

        <div class="col-md-4">
            <div class="card card-stat p-3">
                <div class="muted"><?=e($label)?>
                </div>
        
        <h3><?=$n?></h3>
            </div>
        </div>

        <?php
        endforeach;?>
        </div>

        <div class="card p-3 table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>
                            Booking
                        </th>
                        <th>
                            Customer Details
                        </th>
                        <th>
                            Service
                        </th>
                        <th>
                            Order
                        </th>
                        <th>
                            Amount
                        </th>
                        <th>
                            Update Status/Payment
                        </th>

                        <tbody>
                            <?php
                            foreach($rows as $b):?>
                            <tr>
                                <td>
                                    #
                                    <?=$b['booking_id']?>
                                    <br>
                                    <small>
                                        <?=$b['preferred_date']?>
                                    </small>
                                </td>
                                <td>
                                    <b>
                                        <?=e($b['full_name'])?>
                                    </b>
                                        <br><?=e($b['phone'])?>
                                        <br>
                                        <small>
                                            <?=e($b['address'])?>
                                        </small>
                                </td>
                                <td>
                                    <?=e($b['service_name'])?>
                                    <br><?=$b['weight_kg']?> kg
                                </td>
                                <td>
                                    <?=e($b['fulfillment'])?>
                                    <br><?=e($b['special_instructions'])?>
                                    <br><?=status_badge($b['status'])?>
                                </td>
                                <td>
                                    <?=money($b['amount'])?>
                                    <br><?=e($b['payment_status'])?>
                                </td>
                                <td>
                                    <form method="post" class="vstack gap-2">
                                        <input type="hidden" name="booking_id"
                                        value="<?=$b['booking_id']?>">
                                        <select class="form-select form-select-sm" name="status">

                                        <?php
                                        foreach(array_merge(['Pending'],$allowed) as $s):?>
                                        <option <?=$b['status']===$s?'selected':''?>>
                                            <?=e($s)?>
                                        </option>

                                        <?php
                                        endforeach;?>
                                        </select>

                                        <select class="form-select form-select-sm"
                                                name="payment_status">

                                            <option value="Unpaid"
                                                <?=$b['payment_status'] === 'Unpaid' ? 'selected' : ''?>>
                                                Unpaid
                                            </option>

                                            <option value="Paid"
                                                <?=$b['payment_status'] === 'Paid' ? 'selected' : ''?>>
                                                Paid
                                            </option>

                                        </select>

                                        <button class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                            </tr>

                            <?php
                            endforeach;
                            ?>

                            <?php
                            if(empty(!rows)):?>
                            <tr>
                                <td colspan="6">No booking request yet.
                                </td>
                            </tr>

                            <?php
                            endif;?>

                        </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php

require '../includes/footer.php';

?>