<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid JSON']);
    exit;
}

$customer_name = trim($input['customer_name'] ?? '');
$customer_phone = trim($input['customer_phone'] ?? '');
$customer_address = trim($input['customer_address'] ?? '');
$items = $input['items'] ?? [];

if ($customer_name === '' || $customer_phone === '' || empty($items)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Name, phone, and at least one item are required']);
    exit;
}

// Validate and fetch items
$valid_items = [];
$total = 0;
foreach ($items as $it) {
    $menu_item_id = (int)($it['id'] ?? 0);
    $qty = max(1, (int)($it['quantity'] ?? 1));
    
    $stmt = mysqli_prepare($mysqli, 'SELECT id, name, price FROM menu_items WHERE id = ? AND is_active = 1');
    mysqli_stmt_bind_param($stmt, 'i', $menu_item_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $item = $res ? mysqli_fetch_assoc($res) : null;
    
    if ($item) {
        $valid_items[] = [
            'id' => $item['id'],
            'name' => $item['name'],
            'price' => (float)$item['price'],
            'quantity' => $qty
        ];
        $total += (float)$item['price'] * $qty;
    }
}

if (empty($valid_items)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No valid items in cart']);
    exit;
}

// Create order with unique short id
$attempts = 0;
$maxAttempts = 5;
$ok = false;
$short_id = '';

while ($attempts++ < $maxAttempts && !$ok) {
    $short_id = generate_short_id(8);
    $oStmt = mysqli_prepare($mysqli, 'INSERT INTO orders (short_id, customer_name, customer_phone, customer_address, status) VALUES (?, ?, ?, ?, "Pending")');
    mysqli_stmt_bind_param($oStmt, 'ssss', $short_id, $customer_name, $customer_phone, $customer_address);
    
    if (@mysqli_stmt_execute($oStmt)) {
        $order_id = mysqli_insert_id($mysqli);
        
        // Insert order items
        foreach ($valid_items as $vi) {
            $iStmt = mysqli_prepare($mysqli, 'INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($iStmt, 'iiid', $order_id, $vi['id'], $vi['quantity'], $vi['price']);
            mysqli_stmt_execute($iStmt);
        }
        
        $ok = true;
    } else {
        if (mysqli_errno($mysqli) != 1062) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Could not create order']);
            exit;
        }
    }
}

if (!$ok) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Could not generate tracking ID']);
    exit;
}

echo json_encode([
    'success' => true,
    'tracking_id' => $short_id,
    'total' => number_format($total, 2),
    'items' => $valid_items
]);
