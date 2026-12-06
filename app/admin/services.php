<?php

require_once '../../includes/functions.php';
require_role('admin');
$error='';

if(isset($_GET['delete'])){
    $pdo->prepare(
        'UPDATE services 
        SET is_active=0 
        WHERE service_id=?

    ')->execute([(int)

    $_GET['delete']]);
    flash('Service deactivated.');
    redirect('services.php');
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    
    $id=(int)($_POST['service_id']??0);
    $name=trim($_POST['service_name']);
    $desc=trim($_POST['description']);
    $price=(float)$_POST['price_per_kg'];
    
    if(!$name||$price<0)$error='Enter a service name and a valid price.';
    
    else{
        if($id){$q=$pdo->prepare(
            'UPDATE services 
            SET service_name=?,
                description=?,
                price_per_kg=?,
                is_active=1 
            WHERE service_id=?

        ');
        
        $q->execute([$name,$desc,$price,$id]);
        
        }else{
            $q=$pdo->prepare(
                'INSERT INTO services(service_name,
                    description,
                    price_per_kg) 
                VALUES(?,?,?)
            ');
            
            $q->execute([$name,$desc,$price]);
        }
        
        flash('Service saved.');redirect('services.php');
    }
}

$edit=null;
if(isset($_GET['edit'])){
    $q=$pdo->prepare(
        'SELECT * 
        FROM services 
        WHERE service_id=?
    ');
    
    $q->execute([(int)$_GET['edit']]);
    $edit=$q->fetch();
}

$rows=$pdo->query(
    'SELECT * 
    FROM services 
    ORDER BY service_id
')->fetchAll();

$page_title='Manage Services';
$asset_prefix='../';
require '../../includes/header.php';
require 'nav.php';

?>