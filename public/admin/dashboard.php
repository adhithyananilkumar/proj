<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();
include __DIR__ . '/../../includes/header.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($order_id > 0 && in_array($status, status_options(), true)) {
        $stmt = mysqli_prepare($mysqli, 'UPDATE orders SET status = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'si', $status, $order_id);
        mysqli_stmt_execute($stmt);
    }
}

// Fetch recent orders
$orders = [];
$sql = "SELECT o.*, oi.quantity, oi.price, mi.name AS item_name
        FROM orders o
        LEFT JOIN order_items oi ON oi.order_id = o.id
        LEFT JOIN menu_items mi ON mi.id = oi.menu_item_id
        ORDER BY o.id DESC LIMIT 100";
$res = mysqli_query($mysqli, $sql);
if ($res) { while ($row = mysqli_fetch_assoc($res)) { $orders[] = $row; } }
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Orders</h1>
  <div class="d-flex align-items-center gap-3">
    <a class="btn btn-outline-danger btn-sm" href="<?php echo h(BASE_PATH); ?>public/admin/menu.php">Menu</a>
    <div class="small text-muted">Signed in as <?php echo h($_SESSION['admin_username'] ?? ''); ?> | <a class="link-danger" href="<?php echo h(BASE_PATH); ?>public/admin/login.php?action=logout">Logout</a></div>
  </div>
</div>
<div class="table-responsive shadow-sm">
  <table class="table table-sm align-middle">
    <thead class="table-danger">
      <tr>
        <th>ID</th>
        <th>Track ID</th>
        <th>Customer</th>
        <th>Item</th>
        <th>Total</th>
        <th>Status</th>
        <th>Placed</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$orders): ?>
        <tr><td colspan="8" class="text-center text-muted">No orders yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><?php echo (int)$o['id']; ?></td>
          <td><span class="badge bg-light text-danger border border-danger"><?php echo h($o['short_id']); ?></span></td>
          <td><?php echo h($o['customer_name']); ?><div class="small text-muted"><?php echo h($o['customer_phone']); ?></div></td>
          <td><?php echo h($o['item_name']); ?> × <?php echo (int)$o['quantity']; ?></td>
          <td>$<?php echo number_format((float)$o['price'] * (int)$o['quantity'], 2); ?></td>
          <td><?php echo h($o['status']); ?></td>
          <td class="small text-muted"><?php echo h($o['created_at']); ?></td>
          <td>
            <form method="post" class="d-flex gap-2">
              <input type="hidden" name="order_id" value="<?php echo (int)$o['id']; ?>">
              <select name="status" class="form-select form-select-sm" style="min-width: 140px;">
                <?php foreach (status_options() as $s): ?>
                  <option value="<?php echo h($s); ?>" <?php echo ($s === $o['status']) ? 'selected' : ''; ?>><?php echo h($s); ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-sm btn-danger" name="update_status" type="submit">Update</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
