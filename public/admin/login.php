<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
include __DIR__ . '/../../includes/header.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout_admin();
    echo '<div class="alert alert-info">Logged out.</div>';
}

// Check if admin exists
$adminCount = 0;
$res = mysqli_query($mysqli, 'SELECT COUNT(*) AS c FROM admins');
if ($res) { $row = mysqli_fetch_assoc($res); $adminCount = (int)$row['c']; }

$mode = ($adminCount === 0) ? 'setup' : 'login';
$msg = null; $err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($mode === 'setup' && isset($_POST['setup_admin'])) {
        $u = trim($_POST['username'] ?? '');
        $p = trim($_POST['password'] ?? '');
        if ($u === '' || $p === '') {
            $err = 'Username and password are required.';
        } else {
            $hash = password_hash($p, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($mysqli, 'INSERT INTO admins (username, password_hash) VALUES (?, ?)');
            mysqli_stmt_bind_param($stmt, 'ss', $u, $hash);
            if (mysqli_stmt_execute($stmt)) {
                $msg = 'Admin created. Please log in.';
                $mode = 'login';
            } else {
                $err = 'Could not create admin (maybe username exists).';
            }
        }
    } elseif ($mode === 'login' && isset($_POST['login'])) {
        $u = trim($_POST['username'] ?? '');
        $p = trim($_POST['password'] ?? '');
        if (login_admin($u, $p)) {
            redirect(BASE_PATH . 'public/admin/dashboard.php');
        } else {
            $err = 'Invalid credentials.';
        }
    }
}
?>
<div class="row">
  <div class="col-12 col-md-6 col-lg-4 mx-auto">
    <h1 class="h4 mb-3 text-center"><?php echo ($mode === 'setup') ? 'Set up admin' : 'Admin login'; ?></h1>
    <?php if ($msg): ?><div class="alert alert-success"><?php echo h($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

    <?php if ($mode === 'setup'): ?>
      <div class="alert alert-warning">No admin account found. Create the first admin:</div>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-danger w-100" type="submit" name="setup_admin">Create admin</button>
      </form>
    <?php else: ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-danger w-100" type="submit" name="login">Login</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
