<?php
// Redirect legacy /public/index.php to root /index.php
require_once __DIR__ . '/../includes/config.php';
header('Location: ' . BASE_PATH . 'index.php');
exit;

// Fetch active menu items
$menu = [];
$res = mysqli_query($mysqli, "SELECT id, name, description, price FROM menu_items WHERE is_active = 1 ORDER BY id DESC");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) { $menu[] = $row; }
}

$success = null; $error = null; $created_short_id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $customer_address = trim($_POST['customer_address'] ?? '');
    $menu_item_id = (int)($_POST['menu_item_id'] ?? 0);
    $qty = max(1, (int)($_POST['quantity'] ?? 1));

    if ($customer_name === '' || $customer_phone === '' || $menu_item_id <= 0) {
        $error = 'Please fill in your name, phone, and select a menu item.';
    } else {
        // Get price of selected item
        $stmt = mysqli_prepare($mysqli, 'SELECT price FROM menu_items WHERE id = ? AND is_active = 1');
        mysqli_stmt_bind_param($stmt, 'i', $menu_item_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $item = $res ? mysqli_fetch_assoc($res) : null;
        if (!$item) {
            $error = 'Selected menu item is not available.';
        } else {
            $price = (float)$item['price'];
            // Create order with unique short id; try a few times to avoid collision
            $attempts = 0; $maxAttempts = 5; $ok = false;
            while ($attempts++ < $maxAttempts && !$ok) {
                $short_id = generate_short_id(8);
                $oStmt = mysqli_prepare($mysqli, 'INSERT INTO orders (short_id, customer_name, customer_phone, customer_address, status) VALUES (?, ?, ?, ?, \"Pending\")');
                mysqli_stmt_bind_param($oStmt, 'ssss', $short_id, $customer_name, $customer_phone, $customer_address);
                if (@mysqli_stmt_execute($oStmt)) {
                    $order_id = mysqli_insert_id($mysqli);
                    $iStmt = mysqli_prepare($mysqli, 'INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)');
                    mysqli_stmt_bind_param($iStmt, 'iiid', $order_id, $menu_item_id, $qty, $price);
                    mysqli_stmt_execute($iStmt);
                    $ok = true;
                    $created_short_id = $short_id;
                } else {
                    // duplicate? retry
                    if (mysqli_errno($mysqli) != 1062) { // not duplicate key
                        $error = 'Could not create order. Please try again.';
                        break;
                    }
                }
            }
            if ($ok) {
                $success = 'Order placed! Your tracking ID is ' . h($created_short_id) . '.';
            } elseif (!$error) {
                $error = 'Could not generate tracking ID, please try again.';
            }
        }
    }
}
?>
<div class="row g-4">
  <div class="col-12">
    <div class="text-center mb-3">
      <h1 class="display-6 fw-bold text-danger"><?php echo h(APP_NAME); ?></h1>
      <p class="text-muted">Fresh bites, fast updates. Track your order anytime.</p>
    </div>
    <?php if ($success): ?>
      <div class="alert alert-success">
        <?php echo $success; ?>
        <?php if ($created_short_id): ?>
          <div class="mt-2">Track here: <a href="<?php echo h(BASE_PATH); ?>public/track.php?tid=<?php echo h($created_short_id); ?>">Track Order</a></div>
        <?php endif; ?>
      </div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger"><?php echo h($error); ?></div>
    <?php endif; ?>
  </div>

  <div class="col-12 col-lg-7">
    <h2 class="h5 mb-3">Menu</h2>
    <div class="row g-3">
      <?php if (!$menu): ?>
        <div class="col-12"><div class="alert alert-light border">No menu items yet. Please check back later.</div></div>
      <?php endif; ?>
      <?php foreach ($menu as $m): ?>
        <div class="col-12 col-md-6">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-1"><?php echo h($m['name']); ?></h5>
              <p class="card-text small text-muted"><?php echo h($m['description']); ?></p>
              <div class="fw-bold text-danger">$<?php echo number_format((float)$m['price'], 2); ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <h2 class="h5 mb-3">Place an order</h2>
    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Your name</label>
            <input type="text" name="customer_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="customer_phone" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Address (optional)</label>
            <textarea name="customer_address" class="form-control" rows="2"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Menu item</label>
            <select class="form-select" name="menu_item_id" required>
              <option value="">Select an item</option>
              <?php foreach ($menu as $m): ?>
                <option value="<?php echo (int)$m['id']; ?>"><?php echo h($m['name']); ?> — $<?php echo number_format((float)$m['price'], 2); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" min="1" value="1" name="quantity" class="form-control" required>
          </div>
          <button type="submit" name="place_order" class="btn btn-danger w-100">Place order</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
