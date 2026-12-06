<?php

require_once '../../includes/functions.php';

require_role('admin');
$error='';

if(isset($_GET['toggle'])) {
    $pdo->prepare(
        'UPDATE managers
        SET is_activated=1-is_activated
        WHERE manager_id=?'
    )->execute
    ([(int)$_GET['toggle']]);
    
    flash('Manager account updated.');
    redirect('managers.php');
}

if($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['full_name']);
    $username=trim($_POST['username']);
    $pass=$_POST['password'];

    if(!$name||!username||strlen($pass)<6)
        $errors='Enter a name, username, and password of at least 6 characters.';

    else { 
        try {
            $q=$pdo->prepare(
                'INSERT INTO managers(full_name,username,password)
                VALUES(?,?,?)
            ');
            $q->execute([
                $name,
                $username,
                password_hash
                ($pass,PASSWORD_DEFAULT)
            ]);

            flash('Manager added.');

            redirect('managers.php');

    } catch(PDOException $e) {
        $errors='Username already exist.';
    }
    }
}

$rows=$pdo->query(
    'SELECT *
    FROM managers'
)->fetchAll();

$page_title='Manage Managers';
$asset_prefix='../'; 

require'../../includes/header.php'; 'nav.php';

?>

<h3>Manage managers</h3>

<?php
show_flash();
?>

<?php

if($error):?>

<div class="alert alert-danger"><?=e($error)?></div>

<?php
endif;
?>

<div class="card p-3 mb-3">
    <h5>Add manager</h5>

    <form method="post" class="row g-2">
        <div class="col-md-4">
            <input class="form-control" name="full_name"
            placeholder="Full name" required>
        </div>
        <div class="col-md-3">
            <input class="form-control" name="username"
            placeholder="Username" required>
        </div>
        <div class="col-md-3">
            <input class="form-control" type="password" name="password"
            placeholder="Temporary password" minlength="6" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Add</button>
        </div>
    </form>
</div>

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
                    Status
                </th>
                <th>
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($rows as $m):?>

            <tr>
                <td>
                    <?=e($m['full_name'])?>
                </td>
                <td>
                    <?=e($m['username'])?>
                </td>
                <td>
                    <?=e($m['is_active']?'Active':'Inactive')?>
                </td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" 
                    href="?toggle=<?=$m['manager_id']?>"><?=$m['is_active']?'Deactivate':'Activate'?></a>
                </td>
            </tr>

            <?php

            endforeach;?>
            
        </tbody>
    </table>
</div>