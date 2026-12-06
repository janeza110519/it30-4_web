<?php
require_once '../../functions/functions.php'; 
require_role('user');

$q=$pdo->prepare(
    'SELECT * 
    FROM users 
    WHERE user_id=? 
    AND user_role=\'user\'
'); 
    
    $q->execute([current_user_id()]); 
    $u=$q->fetch(); 
    $error='';
    
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        
        $name=trim($_POST['user_name']??'');
        $username=trim($_POST['user_username']??'');
        $phone=trim($_POST['user_phone']??'');
        $address=trim($_POST['user_address']??'');
        
        if (!$name || !$username || !$phone || !$address) $error='Please complete all fields.';
        
        else {
            
            try {
                $q=$pdo->prepare(
                    'UPDATE users 
                    SET user_name=?,user_username=?,user_phone=?,user_address=? 
                    WHERE user_id=?
                ');
                
                $q->execute([$name,$username,$phone,$address,current_user_id()]);
                $_SESSION['user_name']=$name; 
                $_SESSION['user_email']=$username;
                
                log_activity($pdo,current_user_id(),$username,'updated_profile','success');
            
                flash('Profile updated.'); 
                redirect('profile.php');

        } catch(PDOException $e) { 
            $error='That username is already taken.'; 
        }
    }
}

$page_title='My Profile'; 
$asset_prefix='../../'; 
require '../../includes/header.php'; require 'nav.php';
?>

<div class="container py-4">
    <div class="card p-4 mx-auto" style="max-width:650px">
        <h3>My profile</h3><?php show_flash();?>

        <?php if($error):?>
            <div class="alert alert-danger">
                <?=e($error)?>
            </div>
            
            <?php endif;?>
            
            <form method="post" class="vstack gap-3">
                <div>
                    <label>Full name</label>
                    <input class="form-control" name="user_name" value="
                    <?=e($u['user_name'])?>" required>
                </div>
                <div>
                    <label>Username</label>
                    <input class="form-control" name="user_username" 
                    value="<?=e($u['user_username'])?>" required>
                </div>
                <div>
                    <label>Phone Number</label>
                    <input class="form-control" type="tel" 
                    name="user_phone" value="<?=e($u['user_phone'])?>" required>
                </div>
                <div>
                    <label>Address</label>
                    <textarea class="form-control" name="user_address" rows="2" required><?=e($u['user_address'])?></textarea>
                </div>
                <button class="btn btn-primary">Save changes</button>
            </form>
        </div>
    </div>

    
<?php 
require '../../includes/footer.php'; 
?>
