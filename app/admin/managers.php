<?php
require_once '../../functions/functions.php'; 
require_role('admin'); 
$error='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    
    $name=trim($_POST['user_name']??''); 
    $username=trim($_POST['user_username']??''); 
    $password=$_POST['user_password']??'';

    if (!$name || !$username || strlen($password)<6) $error='Enter a name, username, and password of at least 6 characters.';
    
    else {
        try {
            
            $q=$pdo->prepare(
                "INSERT INTO users(user_name,user_username,user_password,user_role) 
                VALUES(?,?,?,'manager')
            ");

            $q->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT)]);

            log_activity($pdo,current_user_id(),$_SESSION['user_email'],'created_manager_account','success');
            flash('Manager account created.'); 
            redirect('managers.php');

        } catch(PDOException $e) {
            $error='That username is already taken.'; 
        }
    }
}

$rows=$pdo->query(
    "SELECT * 
    FROM users 
    WHERE user_role='manager' 
    ORDER BY user_created_at 
    DESC
")->fetchAll();

$page_title='Manage Managers'; 
$asset_prefix='../../'; 
require '../../includes/header.php'; 
require 'nav.php';
?>

<h3>Manage managers</h3>

<?php show_flash();?>

<?php if($error):?>
    
    <div class="alert alert-danger">
        <?=e($error)?>
    </div>
    
    <?php endif;?>
    
    <div class="card p-3 mb-3">
        <h5>Add manager</h5>
        
        <form method="post" class="row g-2">
            <div class="col-md-4">
                <input class="form-control" name="user_name" placeholder="Full name" required>
            </div>

            <div class="col-md-4">
                <input class="form-control" name="user_username" placeholder="Username" required>
            </div>
            
            <div class="col-md-3">
                <input class="form-control" type="password" name="user_password" placeholder="Temporary password" minlength="6" required>
            </div>
            
            <div class="col-md-1">
                <button class="btn btn-primary w-100">Add</button>
            </div>
        </form>
    </div>
    
    <div class="card p-3 table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Created at</th>
                </tr>
            </thead>
            <tbody>
                
                <?php foreach($rows as $m):?>
                    <tr>
                        <td>
                            <?=e($m['user_name'])?>
                        </td>
                        <td>
                            <?=e($m['user_username'])?>
                        </td>
                        <td>
                            <?=e($m['user_created_at'])?>
                        </td>
                    </tr>

                    <?php endforeach;?>
                </tbody>
            </table>
        </div>
        
<?php require 'end.php'; ?>
