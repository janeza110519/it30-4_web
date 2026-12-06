<?php
require_once '../../includes/functions.php';
require_role('admin');
$error='';

if(isset($_GET['delete'])){
    $pdo->prepare(
        'UPDATE services 
        SET is_active=0 
        WHERE service_id=?
    ')->execute([(int)$_GET['delete']]);
    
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
        if($id){
            $q=$pdo->prepare(
                'UPDATE services 
                SET service_name=?,description=?,price_per_kg=?,is_active=1 
                WHERE service_id=?

            ');$q->execute([$name,$desc,$price,$id]);
        }

        else{
            $q=$pdo->prepare(
                'INSERT INTO services(service_name,description,price_per_kg) 
                VALUES(?,?,?)
            ');$q->execute([$name,$desc,$price]);
        }
        
        flash('Service saved.');
        redirect('services.php');
    }
}

$edit=null;
if(isset($_GET['edit'])){
    $q=$pdo->prepare(
        'SELECT * 
        FROM services 
        WHERE service_id=?
    ');$q->execute([(int)$_GET['edit']]);
    
    $edit=$q->fetch();
}

$rows=$pdo->query(
    'SELECT * 
    FROM services 
    ORDER BY service_id
')->fetchAll();

$page_title='Manage Services';
$asset_prefix='../../';

require '../../includes/header.php';
require 'nav.php';
?>

<h3>Manage services</h3>

<?php 
show_flash();?>

<?php 

if($error):?>
<div class="alert alert-danger">
    <?=e($error)?>
</div>

<?php endif;?>

<div class="card p-3 mb-3">
    <h5><?=$edit?'Edit service':'Add service'?></h5>
    
    <form method="post" class="row g-2">
        <input type="hidden" name="service_id" value="<?=e($edit['service_id']??'')?>">
        
        <div class="col-md-3">
            <input class="form-control" name="service_name" placeholder="Service name" value="<?=e($edit['service_name']??'')?>" required>
        </div>
        
        <div class="col-md-5">
            <input class="form-control" name="description" placeholder="Description" value="<?=e($edit['description']??'')?>">
        </div>
        
        <div class="col-md-2">
            <input class="form-control" type="number" step=".01" min="0" name="price_per_kg" placeholder="Price/kg" value="<?=e($edit['price_per_kg']??'')?>" required>
        </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">Save</button>
            </div>
        </form>
    </div>
<div class="card p-3 table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Service</th>
                <th>Description</th>
                <th>Price/kg</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach($rows as $s):?>
            <tr>
                <td>
                    <?=e($s['service_name'])?>
                </td>
                <td>
                    <?=e($s['description'])?>
                </td>
                <td>
                    <?=money($s['price_per_kg'])?>
                </td>
                <td>
                    <?=$s['is_active']?'Active':'Inactive'?>
                </td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="?edit=<?=$s['service_id']?>">Edit</a> 
                    <a class="btn btn-sm btn-outline-danger" data-confirm="Deactivate this service?" href="?delete=<?=$s['service_id']?>">Deactivate</a>
                </td>
            </tr>
            
            <?php endforeach;?>
        </tbody>
    </table>
</div>

<?php require 'end.php'; ?>
