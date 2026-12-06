<?php
require_once '../../includes/functions.php'; 
require_role('admin');

$rows=$pdo->query(
    "SELECT * 
    FROM users 
    WHERE user_role='user' 
    ORDER BY user_created_at 
    DESC
")->fetchAll();

$page_title='Manage Customers'; 
$asset_prefix='../../'; 

require '../../includes/header.php'; 
require 'nav.php';
?>

<h3>Manage customers</h3>

<?php show_flash();?>

<div class="card p-3 table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Username</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Created at</th>
            </tr>
        </thead>
        <tbody>

    <?php foreach($rows as $u):?>
        <tr>
            <td><?=e($u['user_name'])?></td>
            <td><?=e($u['user_username'])?></td>
            <td><?=e($u['user_phone'])?></td>
            <td><?=e($u['user_address'])?></td>
            <td><?=e($u['user_created_at'])?></td>
        </tr>
    
    <?php endforeach;?>

    <?php if(!$rows):?>
        <tr>
            <td colspan="5">No customer accounts yet.</td>
        </tr>
        
        <?php endif;?>

        </tbody>
    </table>
</div>

<?php require 'end.php'; ?>
