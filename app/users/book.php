<?php
require_once '../../functions/functions.php'; 
require_role('user'); $error='';

$services=$pdo->query(
    'SELECT * 
    FROM services 
    WHERE is_active=1
')->fetchAll();

if($_SERVER['REQUEST_METHOD']==='POST') {
    $sid=(int)($_POST['service_id']??0); 
    $weight=(float)($_POST['weight_kg']??0);
    $date=$_POST['preferred_date']??''; 
    $fulfillment=$_POST['fulfillment']??'';
    $instructions=trim($_POST['special_instructions']??'');
    $phone=trim($_POST['customer_phone']??''); 
    $address=trim($_POST['customer_address']??'');
    
    if($sid<1||$weight<=0||!$date||$date<date('Y-m-d')||!in_array($fulfillment,['Pickup','Drop-off'])||!$phone||!$address) $error='Please check the service, weight, date, and fulfillment option.';
    
    else {
        
        $pdo->beginTransaction();
        $q=$pdo->prepare('SELECT price_per_kg FROM services WHERE service_id=? AND is_active=1'); 
        $q->execute([$sid]); 
        $svc=$q->fetch();
        
        if(!$svc){
            $pdo->rollBack();
            $error='Selected service is unavailable.';
        
        }else {
            $q=$pdo->prepare('INSERT INTO bookings(user_id,service_id,customer_phone,customer_address,weight_kg,preferred_date,fulfillment,special_instructions) VALUES(?,?,?,?,?,?,?,?)');
            $q->execute([current_user_id(),$sid,$phone,$address,$weight,$date,$fulfillment,$instructions]); $bid=$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO payments(booking_id,amount) VALUES(?,?)")->execute([$bid,$weight*$svc['price_per_kg']]);
            $pdo->commit(); 
            
            log_activity($pdo,current_user_id(),$_SESSION['user_email'],'created_laundry_booking','success'); 
            flash('Booking submitted successfully.'); 
            redirect('history.php');
        }
    }
}

$page_title='Book Laundry'; 
$asset_prefix='../../'; 
require '../../includes/header.php'; 
require 'nav.php';?>

<div class="container py-4">
    <div class="card p-4 mx-auto" style="max-width:720px">
        <h3>Book a laundry service</h3>
        
        <?php if($error):?>
            <div class="alert alert-danger">
                <?=e($error)?>
            </div>
            
            <?php endif;?>
            
            <form method="post" class="row g-3">
                <div class="col-md-7">
                    <label class="form-label">Laundry service</label>
                    <select name="service_id" class="form-select" required>
                        <option value="">Choose service</option>
                        
                        <?php foreach($services as $s):?>
                            <option value="<?=$s['service_id']?>">
                                <?=e($s['service_name'])?> — <?=money($s['price_per_kg'])?>/kg</option>
                                <?php endforeach;?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Weight (kg)</label>
                            <input type="number" min="0.1" step="0.1" name="weight_kg" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Preferred date</label>
                            <input type="date" min="<?=date('Y-m-d')?>" name="preferred_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone number</label>
                            <input name="customer_phone" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input name="customer_address" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pickup or drop-off</label>
                            <select name="fulfillment" class="form-select">
                                <option>Pickup</option>
                                <option>Drop-off</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Special instructions</label>
                            <textarea name="special_instructions" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary">Submit booking</button>
                        </div>
                    </form>
                </div>
            </div>

<?php 
require '../../includes/footer.php'; ?>
