<?php
require_once '../../includes/functions.php';
require_role('manager');
$error='';

$allowed=['Confirmed','Cancelled','Completed'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bid = (int)($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $payment = $_POST['payment_status'] ?? 'Unpaid';

    if (
        $bid > 0 &&
        in_array($status, $allowed, true) &&
        in_array($payment, ['Paid', 'Unpaid'], true)
    ) {

        try {
            $pdo->beginTransaction();

            // Update booking status
            $stmt = $pdo->prepare(
                'UPDATE bookings SET status = ? WHERE booking_id = ?'
            );
            $stmt->execute([$status, $bid]);

            // Update payment status
            $stmt = $pdo->prepare(
                'UPDATE payments SET payment_status = ? WHERE booking_id = ?'
            );
            $stmt->execute([$payment, $bid]);

            $pdo->commit();

            log_activity(
                $pdo,
                current_user_id(),
                $_SESSION['user_email'],
                'updated_booking_status_or_payment',
                'success'
            );

            flash('Booking and payment updated.');
            redirect('index.php');

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = 'Unable to update booking and payment.';
        }

    } else {
        $error = 'Invalid update.';
    }
}

$counts=[
    'New bookings'=>$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Pending'")->fetchColumn(),
    'Ongoing'=>$pdo->query("SELECT COUNT(*) FROM bookings WHERE status IN ('Confirmed','Processing','Ready for Pickup')")->fetchColumn(),
    'Completed'=>$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Completed'")->fetchColumn()];
    
    $rows=$pdo->query(
        "SELECT b.*,u.user_name,b.customer_phone,b.customer_address,s.service_name,p.amount,p.payment_status 
        FROM bookings b 
        JOIN users u 
        ON u.user_id=b.user_id 
        JOIN services s 
        ON s.service_id=b.service_id 
        LEFT JOIN payments p 
        ON p.booking_id=b.booking_id 
        ORDER BY b.created_at 
        DESC

    ")->fetchAll();
    
$page_title='Manager Dashboard';
$asset_prefix='../../';
require '../../includes/header.php';?>
    
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-2 sidebar">
                <h5 class="brand px-2">Manager Panel</h5>
                <a href="index.php">Laundry Operations</a>
                <a href="../../logout.php">Logout</a>
            </aside>
            <main class="col-md-10 content">
                
                <h3>Daily laundry operations</h3>
                
                <?php show_flash();?>
                
                <?php if($error):?>
                    <div class="alert alert-danger">
                        <?=e($error)?>
                    </div>
                    
                    <?php endif;?>
                    
                    <div class="row g-3 mb-4">

                        <?php foreach($counts as $label=>$n):?>
                            
                            <div class="col-md-4">
                                <div class="card card-stat p-3">
                                    <div class="muted">
                                        <?=e($label)?>
                                    </div>
                                    <h3><?=$n?></h3>
                                </div>
                            </div>

                            <?php endforeach;?>
                        </div>
                        
                        <div class="card p-3 table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Customer details</th>
                                        <th>Service</th>
                                        <th>Order</th>
                                        <th>Amount</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <?php foreach($rows as $b):?>
                                        
                                        <tr>
                                            <!-- Customer Details -->
                                             <td>
                                                <b><?=e($b['user_name'])?></b>
                                                <br><?=e($b['customer_phone'])?>
                                                <br>
                                                <small><?=e($b['customer_address'])?></small>
                                            </td>
                                            <!-- Service -->
                                             <td>
                                                <?=e($b['service_name'])?>
                                                <br>
                                                <?=e($b['weight_kg'])?> kg
                                            </td>

                                            <!-- Order -->
                                            <td>
                                                <?=e($b['fulfillment'])?>
                                                <br>
                                                <?=e($b['special_instructions'])?>
                                                <br>
                                                <?=status_badge($b['status'])?>
                                            </td>

                                            <!-- Amount -->
                                            <td>
                                                <?=money($b['amount'])?>
                                            </td>

                                            <!-- Payment -->
                                            <td>
                                                <form method="post" class="vstack gap-2">
                                                    <input type="hidden" name="booking_id" value="<?=$b['booking_id']?>">
                                                    <select class="form-select form-select-sm" name="payment_status">

                                                        <option value="Unpaid"<?=$b['payment_status']==='Unpaid'?'selected':''?>>Unpaid</option>
                                                        <option value="Paid"<?=$b['payment_status']==='Paid'?'selected':''?>>Paid</option>

                                                    </select>
                                            </td>

                                            <!-- Booking Status -->
                                            <td>
                                                    <select class="form-select form-select-sm"
                                                            name="status">

                                                        <?php foreach($allowed as $s):?>
                                                            <option value="<?=e($s)?>"
                                                                <?=$b['status']===$s?'selected':''?>>
                                                                <?=e($s)?>
                                                            </option>
                                                        <?php endforeach;?>
                                                    </select>

                                                    <button type="submit" class="btn btn-sm btn-primary mt-2">
                                                        Update
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                            
                                    <?php endforeach;?>
                                            
                                    <?php if(!$rows):?>
                                            
                                    <tr>
                                        <td colspan="6">
                                        No booking requests yet.
                                        </td>
                                    </tr>
                                    
                                    <?php endif;?>
                                </tbody>
                            </table>
                        </div>
            </main>
        </div>
    </div>

<?php 
require '../../includes/footer.php'; 
?>
