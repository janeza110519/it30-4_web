<?php
require_once '../includes/functions.php'; 
require_role('user'); 
$error='';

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
    
    if($sid<1||$weight<=0||!$date||$date<date('Y-m-d')||!in_array($fulfillment,['Pickup','Drop-off'])) $error='Please check the service, weight, date, and fulfillment option.';
    
    else {
        $pdo->beginTransaction();
        $q=$pdo->prepare(
            'SELECT price_per_kg 
            FROM services 
            WHERE service_id=? 
            AND is_active=1
        '); 
        
        $q->execute([$sid]); 
        $svc=$q->fetch();

        if(!$svc){
            $pdo->rollBack();
            $error='Selected service is unavailable.';
        }else {
            $q=$pdo->prepare(
                'INSERT INTO bookings(user_id,
                    service_id,
                    weight_kg,
                    preferred_date,
                    fulfillment,
                    special_instructions) 
                VALUES(?,?,?,?,?,?)
            ');
            
            $q->execute(
                [current_user_id(),
                $sid,
                $weight,
                $date,
                $fulfillment,
                $instructions]
            );
            
            $bid=$pdo->lastInsertId();
            
            $pdo->prepare(
                "INSERT INTO payments(booking_id,amount) 
                VALUES(?,?)
            ")->execute(
                [$bid,
                $weight*$svc['price_per_kg']]
            );
            
            $pdo->commit(); 
            flash('Booking submitted successfully.'); 
            redirect('history.php');
        }
    }
}

$page_title='Book Laundry'; 
$asset_prefix='../'; 
require '../includes/header.php'; 
require 'nav.php';

?>