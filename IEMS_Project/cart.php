<?php
session_start();
require_once __DIR__ . '/config/db.php';
$pdo = getPDO();
$cartItems = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart | IEMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body { font-family: Inter, sans-serif; background: #f9fafb; margin: 0; }
.container { max-width: 900px; margin: 3rem auto; background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 1rem; border-bottom: 1px solid #eee; text-align: center; }
th { background: #2563eb; color: #fff; }
img { width: 80px; border-radius: 8px; }
.btn { background: #2563eb; color: #fff; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer; }
.btn:hover { background: #1e3a8a; }
.qty-input { width: 60px; text-align: center; padding: 0.3rem; border: 1px solid #ccc; border-radius: 6px; }
.total { text-align: right; font-weight: bold; margin-top: 1rem; }
</style>
<script src="/IEMS_Project/js/app.js"></script>
</head>
<body>
<div class="container">
<h2>Your Shopping Cart</h2>

<?php if (empty($cartItems)): ?>
  <p>Your cart is empty. <a href="/IEMS_Project/index.php">Continue shopping</a>.</p>
<?php else: ?>
  <table>
    <tr><th>Product</th><th>Image</th><th>Quantity</th><th>Price</th><th>Total</th><th>Action</th></tr>
    <?php foreach ($cartItems as $id => $qty): 
      $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
      $stmt->execute([$id]);
      $product = $stmt->fetch();
      if (!$product) continue;
      $itemTotal = $product['price'] * $qty;
      $total += $itemTotal;
    ?>
    <tr>
      <td><?= htmlspecialchars($product['name']) ?></td>
      <td><img src="/IEMS_Project/<?= htmlspecialchars($product['image_path']) ?>" alt=""></td>
      <td>
        <input type="number" class="qty-input" value="<?= $qty ?>" min="1" onchange="updateCart(<?= $id ?>, this.value)">
      </td>
      <td>R<?= number_format($product['price'], 2) ?></td>
      <td>R<?= number_format($itemTotal, 2) ?></td>
      <td><button class="btn" onclick="removeFromCart(<?= $id ?>)">Remove</button></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <p class="total">Grand Total: R<?= number_format($total, 2) ?></p>
  <a href="actions/checkout.php"><button class="btn">Proceed to Checkout</button></a>
<?php endif; ?>
</div>
</body>
</html>
