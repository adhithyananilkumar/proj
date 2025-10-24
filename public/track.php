<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
include __DIR__ . '/../includes/header.php';

$tid = trim($_GET['tid'] ?? ($_POST['tid'] ?? ''));
$order = null; $items = []; $notFound = false;
if ($tid !== '') {
    $stmt = mysqli_prepare($mysqli, 'SELECT * FROM orders WHERE short_id = ?');
    mysqli_stmt_bind_param($stmt, 's', $tid);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $order = $res ? mysqli_fetch_assoc($res) : null;
    if ($order) {
        $stmt2 = mysqli_prepare($mysqli, 'SELECT oi.quantity, oi.price, mi.name FROM order_items oi JOIN menu_items mi ON mi.id = oi.menu_item_id WHERE oi.order_id = ?');
        mysqli_stmt_bind_param($stmt2, 'i', $order['id']);
        mysqli_stmt_execute($stmt2);
        $res2 = mysqli_stmt_get_result($stmt2);
        while ($row = mysqli_fetch_assoc($res2)) { $items[] = $row; }
    } else {
        $notFound = true;
    }
}

$statusSteps = ['Pending', 'Preparing', 'Ready', 'Completed'];
$currentIndex = $order ? array_search($order['status'], $statusSteps) : -1;
if ($currentIndex === false) $currentIndex = -1;
?>
<div class="row g-4">
  <div class="col-12 col-lg-8 mx-auto fade-in">
    <div class="text-center mb-4">
      <h1 class="h3 fw-bold mb-3">
        <svg width="32" height="32" viewBox="0 0 20 20" fill="currentColor" style="vertical-align: middle; margin-right: 8px;">
          <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
          <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"/>
        </svg>
        Track Your Order
      </h1>
      <p class="text-muted">Enter your tracking ID to see order status</p>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <form method="get">
          <div class="input-group input-group-lg">
            <input type="text" name="tid" class="form-control" placeholder="Enter tracking ID (e.g., A2B3C4D5)" value="<?php echo h($tid); ?>" required style="border-radius: 12px 0 0 12px;">
            <button class="btn btn-danger" type="submit" style="border-radius: 0 12px 12px 0; padding: 0 2rem;">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
              </svg>
            </button>
          </div>
        </form>
      </div>
    </div>

    <?php if ($notFound): ?>
      <div class="alert alert-warning fade-in" style="border-radius: 12px;">
        <svg width="24" height="24" viewBox="0 0 20 20" fill="currentColor" style="vertical-align: middle; margin-right: 8px;">
          <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        <strong>Order not found.</strong> Please check your tracking ID and try again.
      </div>
    <?php endif; ?>

    <?php if ($order): ?>
      <div class="card shadow-sm fade-in" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; border: none; padding: 1.5rem;">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="small opacity-75 mb-1">Tracking ID</div>
              <div class="h4 mb-0 fw-bold"><?php echo h($order['short_id']); ?></div>
            </div>
            <span class="badge" style="background: rgba(255,255,255,0.2); font-size: 1rem; padding: 0.5rem 1rem; border-radius: 8px;">
              <?php echo h($order['status']); ?>
            </span>
          </div>
        </div>
        
        <div class="card-body" style="padding: 2rem;">
          <!-- Status timeline -->
          <div class="mb-4">
            <div class="d-flex justify-content-between position-relative" style="margin: 0 0 2rem 0;">
              <div style="position: absolute; top: 20px; left: 0; right: 0; height: 4px; background: #e0e0e0; z-index: 0;"></div>
              <div style="position: absolute; top: 20px; left: 0; height: 4px; background: linear-gradient(90deg, #dc3545, #ff6b7a); z-index: 1; width: <?php echo $currentIndex >= 0 ? (($currentIndex + 1) / count($statusSteps)) * 100 : 0; ?>%; transition: width 0.5s ease;"></div>
              
              <?php foreach ($statusSteps as $idx => $step): ?>
                <?php $isActive = $idx <= $currentIndex; $isCurrent = $order['status'] === $step; ?>
                <div class="text-center position-relative" style="z-index: 2; flex: 1;">
                  <div class="mx-auto mb-2" style="width: 40px; height: 40px; border-radius: 50%; background: <?php echo $isActive ? 'linear-gradient(135deg, #dc3545, #c82333)' : '#e0e0e0'; ?>; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: all 0.3s ease; <?php echo $isCurrent ? 'transform: scale(1.2);' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="white">
                      <?php if ($isActive): ?>
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                      <?php else: ?>
                        <circle cx="10" cy="10" r="3"/>
                      <?php endif; ?>
                    </svg>
                  </div>
                  <small class="fw-semibold" style="color: <?php echo $isActive ? '#dc3545' : '#757575'; ?>;"><?php echo h($step); ?></small>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Order details -->
          <div class="row g-3">
            <div class="col-md-6">
              <div class="p-3" style="background: #f5f5f5; border-radius: 12px;">
                <div class="small text-muted mb-1">Customer</div>
                <div class="fw-bold"><?php echo h($order['customer_name']); ?></div>
                <div class="small text-muted"><?php echo h($order['customer_phone']); ?></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3" style="background: #f5f5f5; border-radius: 12px;">
                <div class="small text-muted mb-1">Order Date</div>
                <div class="fw-bold"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                <div class="small text-muted"><?php echo date('h:i A', strtotime($order['created_at'])); ?></div>
              </div>
            </div>
          </div>

          <?php if (!empty($order['customer_address'])): ?>
            <div class="mt-3 p-3" style="background: #f5f5f5; border-radius: 12px;">
              <div class="small text-muted mb-1">Delivery Address</div>
              <div><?php echo h($order['customer_address']); ?></div>
            </div>
          <?php endif; ?>

          <!-- Items -->
          <div class="mt-4">
            <h6 class="fw-bold mb-3">Order Items</h6>
            <?php 
            $total = 0;
            foreach ($items as $item): 
              $subtotal = (float)$item['price'] * (int)$item['quantity'];
              $total += $subtotal;
            ?>
              <div class="d-flex justify-content-between align-items-center mb-2 p-2" style="background: #fafafa; border-radius: 8px;">
                <div>
                  <span class="fw-semibold"><?php echo h($item['name']); ?></span>
                  <span class="text-muted small"> × <?php echo (int)$item['quantity']; ?></span>
                </div>
                <span class="text-danger fw-bold">$<?php echo number_format($subtotal, 2); ?></span>
              </div>
            <?php endforeach; ?>
            
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3" style="border-top: 2px solid #e0e0e0;">
              <span class="h6 mb-0 fw-bold">Total</span>
              <span class="h5 mb-0 text-danger fw-bold">$<?php echo number_format($total, 2); ?></span>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<style>
@media (max-width: 768px) {
  .d-flex.justify-content-between {
    flex-wrap: nowrap !important;
  }
  .d-flex.justify-content-between > div {
    font-size: 0.75rem;
  }
  .d-flex.justify-content-between > div > div:first-child {
    width: 32px !important;
    height: 32px !important;
  }
  .d-flex.justify-content-between > div > div:first-child svg {
    width: 16px !important;
    height: 16px !important;
  }
}
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>
