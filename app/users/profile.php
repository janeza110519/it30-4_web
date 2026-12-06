<?php
require_once '../../includes/functions.php';
require_role('user'); 

$q=$pdo->prepare(
    'SELECT * 
    FROM users 
    WHERE user_id=?
');

$q->execute(
    [current_user_id()]
);

$u=$q->fetch();$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){

    $name=trim($_POST['full_name']);
    $email=trim($_POST['email']);
    $phone=trim($_POST['phone']);
    $address=trim($_POST['address']);

    if(!$name||!filter_var(
        $email,FILTER_VALIDATE_EMAIL)||!$phone||!$address)
        $error='Please complete all fields with a valid email.';

        else {try{$q=$pdo->prepare(
            'UPDATE users 
            SET full_name=?,
                email=?,
                phone=?,
                address=? 
            WHERE user_id=?
        ');

        $q->execute(
            [$name,
            $email,
            $phone,
            $address,
            current_user_id()]
        );
        $_SESSION['name']=$name;
        flash('Profile updated.');
        redirect('profile.php');
        
        }catch(PDOException $e){
            $error='That email is already in use.';
        }
    }
}

$page_title='My Profile';
$asset_prefix='../';
require '../../includes/header.php';
require 'nav.php';
?>

<div class="container py-4">
    <div class="card p-4 mx-auto" style="max-width:650px">
        <h3>My profile</h3>
        
<?php 
show_flash();?>

<?php
if($error):?>

<div class="alert alert-danger">
    <?=e($error)?>
</div>

<?php
endif;?>

<form method="post" clas="vstack gap-3">
    <div>
        <label>
            Full name
        </label>
        <input class="form-control"
        name="full_name"
        value="<?=e($u['full_name'])?>" required>
    </div>
    <div>
        <label>
            Email
        </label>
        <input class="form-control"
        type="email"
        name="email"
        value="<?=e($u['email'])?>" required>
    </div>
    <div>
        <label>
            Phone
        </label>
        <input class="form-control"
        name="phone"
        value="<?=e($u['phone'])?>" required>
    </div>
    <div>
        <label>
            Address
        </label>
        <textarea class="form-control"
        name="address" 
        required><?=e($u['address'])?>
        </textarea>
    </div>
        <button class="btn btn-primary">
            Save changes
        </button>
</form>
    </div>
</div>

<?php

require '../../includes/footer.php';

?>