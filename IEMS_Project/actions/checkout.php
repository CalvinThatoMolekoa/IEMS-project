<?php
session_start();
require_once __DIR__ . '/../config/db.php';


$pdo = getPDO();
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;

// Load cart products
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $stmt = $pdo->query("SELECT id, name, price FROM products WHERE id IN ($ids)");
    $items = $stmt->fetchAll();
    foreach ($items as $item) {
        $total += $item['price'] * $cart[$item['id']];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $address = trim($_POST['address'] ?? '');

    if (!$fullname || !$email || !$address) {
        $error = "All fields are required with a valid email.";
    } elseif (!$items) {
        $error = "Your cart is empty.";
    } else {
        try {
            $pdo->beginTransaction();

            // Insert order
            $orderStmt = $pdo->prepare("INSERT INTO orders (customer_id, total, status) VALUES (?, ?, 'PAID')");
            $customerId = $_SESSION['user_id'] ?? null;
            $orderStmt->execute([$customerId ?: 0, $total]);
            $orderId = $pdo->lastInsertId();

            // Insert order items
            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, unit_price, quantity) VALUES (?, ?, ?, ?)");
            foreach ($items as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['price'], $cart[$item['id']]]);
            }

            // Reduce stock
            $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            foreach ($items as $item) {
                $stockStmt->execute([$cart[$item['id']], $item['id']]);
            }

            $pdo->commit();

            // Clear cart after checkout
            unset($_SESSION['cart']);

            $success = "Order placed successfully! Thank you for shopping with us.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Checkout failed. Please try again later.";
            error_log($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | IEMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="/iems_project/css/style.css">
<style>
  body { font-family: Inter, sans-serif; background: #f9fafb; margin: 0; }
  .container { max-width: 800px; margin: 3rem auto; background: #fff; border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); padding: 2.5rem; }
  h2 { text-align: center; margin-bottom: 2rem; }
  form { display: flex; flex-direction: column; gap: 1rem; }
  label { font-weight: 500; }
  input, textarea {
    padding: 0.7rem;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    width: 100%;
  }
  .summary {
    margin: 2rem 0;
    background: #f3f4f6;
    padding: 1rem;
    border-radius: 8px;
  }
  .btn {
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0.8rem 1.2rem;
    cursor: pointer;
    font-size: 1rem;
    transition: background 0.2s ease;
  }
  .btn:hover { background: #1e3a8a; }
  .message { text-align: center; font-weight: 600; margin-bottom: 1.5rem; }
  .success { color: #16a34a; }
  .error { color: #dc2626; }
</style>
</head>
<body>

<div class="container">
  <h2>Checkout</h2>

  <?php if (!empty($error)): ?>
    <p class="message error"><?= htmlspecialchars($error) ?></p>
  <?php elseif (!empty($success)): ?>
    <p class="message success"><?= htmlspecialchars($success) ?></p>
    <p style="text-align:center;"><a href="/iems_project/index.php" class="btn">Back to Home</a></p>
  <?php elseif (!$items): ?>
    <p class="message error">Your cart is empty. <a href="/iems_project/index.php">Return to Shop</a></p>
  <?php else: ?>
    <div class="summary">
      <strong>Order Summary:</strong><br>
      <?php foreach($items as $item): ?>
        <?= htmlspecialchars($item['name']); ?> × <?= $cart[$item['id']]; ?> — R<?= number_format($item['price'] * $cart[$item['id']], 2); ?><br>
      <?php endforeach; ?>
      <hr>
      <strong>Total: R<?= number_format($total, 2); ?></strong>
    </div>

    <form method="POST" novalidate>
      <label for="fullname">Full Name</label>
      <input type="text" name="fullname" id="fullname" required>

      <label for="email">Email</label>
      <input type="email" name="email" id="email" required>

      <label for="address">Shipping Address</label>
      <textarea name="address" id="address" rows="3" required></textarea>

      <button type="submit" class="btn">Place Order</button>
    </form>
  <?php endif; ?>
</div>

</body>
</html>
