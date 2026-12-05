<?php
require_once '../includes/functions.php';
require_role('admin');

if(isset($_GET['toggle'])){
    
    $pdo->prepare(
        'UPDATE users 
        SET is_active=1-is_active 
        WHERE user_id=?
        
    ')->execute([(int)$_GET['toggle']]);
    flash('Customer account updated.');
    redirect('users.php');
}

$rows=$pdo->query(
    'SELECT * 
    FROM users 
    ORDER BY created_at 
    DESC
')->fetchAll();

$page_title='Manage Customers';
$asset_prefix='../';
require '../includes/header.php';
require 'nav.php';
?>

<h3>Manage customers</h3>

<?php
show_flash();?>

<div class="card p-3 table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>
                    Name
                </th>
                <th>
                    Username
                </th>
                <th>
                    Email
                </th>
                <th>
                    Phone
                </th>
                <th>
                    Status
                </th>
                <th>
                    Action
                </th>
            </tr>
        </thead>
        <tbody>

        <?php
        foreach($rows as $u):?>

        <tr>
            <td>
                <?=e($u['full_name'])?>
            </td>
            <td>
                <?=e($u['username'])?>
            </td>
            <td>
                <?=e($u['email'])?>
            </td>
            <td>
                <?=e($u['phone'])?>
            </td>
            <td>
                <?=$u['is_active']?'Active':'Inactive'?>
            </td>
            <td>
                <a class="btn btn-sm btn-outline-primary" href="?toggle=<?=$u['user_id']?>"><?= $u['is_active']?'Deactivate':'Activate' ?></a>
            </td>
        </tr>

        <?php
        endforeach;?>
        </tbody>
    </table>
</div>

<?php

require 'end.php';?>