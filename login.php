
<?php
require_once __DIR__ . '/includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    $tables = [
        'user' => ['users', 'user_id'],
        'admin' => ['admins', 'admin_id'],
        'manager' => ['managers', 'manager_id']
    ];

    if (isset($tables[$role])) {

        [$table, $idcol] = $tables[$role];

        $q = $pdo->prepare(
            "SELECT * FROM $table
             WHERE username = ? AND is_active = 1"
        );

        $q->execute([$username]);
        $account = $q->fetch();

        if ($account && password_verify(
            $password,
            $account['password']
        )) {

            session_regenerate_id(true);

            $_SESSION['role'] = $role;
            $_SESSION['account_id'] = $account[$idcol];
            $_SESSION['name'] = $account['full_name'];

            if ($role === 'admin') {
                redirect('admin/index.php');
            } elseif ($role === 'manager') {
                redirect('manager/index.php');
            } else {
                redirect('customer/index.php');
            }
        }
    }

    $error = 'Invalid username, password, or account type.';
}

$page_title = 'Login';
$asset_prefix = '';

require 'includes/header.php';
?>

<div class="container auth-wrap">
    <div class="card p-4">
        <h3 class="brand">Laundry Booking System</h3>
        <p class="muted">Sign in to continue.</p>

        <?php
        show_flash(); ?>

        <?php if($error): ?>
            <div class="alert alert-danger">
                <?=e($error)?>
            </div>

            <?php
            endif; ?>

        <form method="post" class="vstack gap-3">
            <div>
                <label class="form-label">Account type</label>
                <select name="role" class="form-select">
                    <option value="user">Customer</option>
                    <option value="manager">Manager</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <label class="form-label">Username</label>
                <input class="form-control" name="username" required>
            </div>
            <div>
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" required>
            </div>
            <button class="btn btn-primary">Login</button>
        </form>
        <p class="mt-3 mb-0 text-center">New customer?
            <a href="register.php">Create an account</a>
        </p>
        <p class="small muted mt-3 mb-0">Demo Staff: admin / password or manager / password</p>
    </div>
</div>

<?php
require 'includes/footer.php'; ?>

