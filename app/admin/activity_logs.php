<?php
require_once '../../functions/functions.php'; 
require_role('admin');

$logs=$pdo->query(
    'SELECT * 
    FROM activity_logs 
    ORDER BY activity_log_created_at 
    DESC LIMIT 300

')->fetchAll();

$page_title='Activity Logs'; 
$asset_prefix='../../'; 
require '../../includes/header.php'; 
require 'nav.php';
?>

<h3>Activity logs</h3>

<div class="card p-3 table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Log ID</th>
                <th>User ID</th>
                <th>Email</th>
                <th>Action</th>
                <th>Status</th>
                <th>Date and time</th>
            </tr>
        </thead>
        <tbody>
            
            <?php foreach($logs as $log): ?>
                <tr>
                    <td><?=e($log['activity_log_id'])?>
                </td>
                <td><?=e($log['user_id'] ?? '—')?></td>
                <td><?=e($log['user_email'])?></td>
                <td><?=e($log['activity_log_action'])?></td>
                <td><?=e($log['activity_log_status'])?></td>
                <td><?=e($log['activity_log_created_at'])?></td>
            </tr>
            
            <?php endforeach; ?>
            
            <?php if(!$logs): ?>
                <tr>
                    <td colspan="6" class="text-center">No activity recorded yet.</td>
                </tr>
                
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php 
    require 'end.php'; 
    ?>
