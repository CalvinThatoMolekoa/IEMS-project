<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: actions/login.php');
    exit();
}

$pdo = getPDO();
$userId = (int) $_SESSION['user_id'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Validate and get order ID
$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($orderId <= 0) {
    header('Location: orders.php');
    exit();
}

// Fetch order record
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("<h3>Order not found.</h3>");
}

// 🔒 Authorization fix:
// Allow edit if (user owns order) OR (admin role)
if ($order['customer_id'] != $userId && !$isAdmin) {
    die("<h3 style='color:red;text-align:center;'>Unauthorized access</h3>");
}

// Allow edits only if order is still pending
$readonly = ($order['status'] !== 'PENDING');

// CSRF Token setup
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_token'];

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$readonly) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = "Invalid security token. Please try again.";
    } else {
        $shipping = trim($_POST['shipping_address'] ?? '');
        if (empty($shipping)) {
            $errors[] = "Shipping address cannot be empty.";
        } else {
            $stmt = $pdo->prepare("UPDATE orders SET shipping_address = :ship, updated_at = NOW() WHERE id = :id");
            $stmt->execute([':ship' => $shipping, ':id' => $orderId]);
            $success = "Order updated successfully!";
            // Reload updated order
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id");
            $stmt->execute([':id' => $orderId]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Order #<?php echo htmlspecialchars($orderId); ?> — IEMS</title>
<link rel="stylesheet" href="css/style.css">
<style>
  .form-box {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 1.5rem;
    max-width: 600px;
    margin: 2rem auto;
  }
  textarea {
    width: 100%;
    padding: 0.7rem;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 1rem;
    font-family: inherit;
  }
  .btn {
    background: #2563eb;
    color: #fff;
    padding: 0.7rem 1rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
  }
  .btn:hover { background: #1e40af; }
  .error, .success {
    text-align: center;
    padding: 0.8rem;
    border-radius: 8px;
    margin-bottom: 1rem;
  }
  .error { background: #fee2e2; color: #991b1b; }
  .success { background: #dcfce7; color: #065f46; }
</style>
</head>
<body>
<div class="container">
  <h1>Edit Order #<?php echo (int)$orderId; ?></h1>

  <?php if ($errors): ?>
    <div class="error"><?php echo implode('<br>', $errors); ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="success"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <?php if ($readonly): ?>
    <p>This order is <strong><?php echo htmlspecialchars($order['status']); ?></strong> and cannot be edited.</p>
    <a class="btn" href="orders.php">Back to Orders</a>
  <?php else: ?>
    <form method="POST" class="form-box">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
      <label>Shipping Address:</label>
      <textarea name="shipping_address" rows="3" required><?php echo htmlspecialchars($order['shipping_address'] ?? ''); ?></textarea>
      <button type="submit" class="btn">Save Changes</button>
      <a href="orders.php" class="btn" style="background:#9ca3af;">Cancel</a>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
