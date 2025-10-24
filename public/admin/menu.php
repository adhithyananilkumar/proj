<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin();
include __DIR__ . '/../../includes/header.php';

$msg = $err = null;

// Add item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    if ($name === '' || $price <= 0) {
        $err = 'Name and price are required (price > 0).';
    } else {
        $stmt = mysqli_prepare($mysqli, 'INSERT INTO menu_items (name, description, price, is_active) VALUES (?, ?, ?, 1)');
        mysqli_stmt_bind_param($stmt, 'ssd', $name, $desc, $price);
        if (mysqli_stmt_execute($stmt)) {
            $msg = 'Menu item added.';
        } else {
            $err = 'Failed to add item.';
        }
    }
}

// Toggle active
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    if ($id > 0) {
        mysqli_query($mysqli, "UPDATE menu_items SET is_active = 1 - is_active WHERE id = $id");
    }
}

// Delete item
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        mysqli_query($mysqli, "DELETE FROM menu_items WHERE id = $id LIMIT 1");
    }
}

// Fetch items
$items = [];
$res = mysqli_query($mysqli, 'SELECT * FROM menu_items ORDER BY id DESC');
if ($res) { while ($row = mysqli_fetch_assoc($res)) { $items[] = $row; } }
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Menu</h1>
  <div>
    <a class="btn btn-outline-danger btn-sm" href="<?php echo h(BASE_PATH); ?>public/admin/dashboard.php">Orders</a>
  </div>
</div>

<?php if ($msg): ?><div class="alert alert-success"><?php echo h($msg); ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <form method="post" class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" name="name" required>
      </div>
      <div class="col-md-5">
        <label class="form-label">Description</label>
        <input type="text" class="form-control" name="description">
      </div>
      <div class="col-md-2">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" min="0" class="form-control" name="price" required>
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <button class="btn btn-danger w-100" name="add_item" type="submit">Add</button>
      </div>
    </form>
  </div>
</div>

<div class="table-responsive shadow-sm">
  <table class="table table-sm align-middle">
    <thead class="table-danger">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Status</th>
        <th>Created</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$items): ?>
        <tr><td colspan="7" class="text-center text-muted">No items.</td></tr>
      <?php endif; ?>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?php echo (int)$it['id']; ?></td>
          <td><?php echo h($it['name']); ?></td>
          <td class="text-muted small"><?php echo h($it['description']); ?></td>
          <td>$<?php echo number_format((float)$it['price'], 2); ?></td>
          <td><?php echo $it['is_active'] ? '<span class="badge bg-success-subtle text-success border border-success">Active</span>' : '<span class="badge bg-secondary-subtle text-secondary border border-secondary">Inactive</span>'; ?></td>
          <td class="small text-muted"><?php echo h($it['created_at']); ?></td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-outline-danger" href="?toggle=<?php echo (int)$it['id']; ?>"><?php echo $it['is_active'] ? 'Deactivate' : 'Activate'; ?></a>
            <a class="btn btn-sm btn-outline-secondary" href="?delete=<?php echo (int)$it['id']; ?>" onclick="return confirm('Delete this item?');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
