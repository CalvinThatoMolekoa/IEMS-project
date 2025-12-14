<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: actions/login.php');
    exit();
}

$pdo = getPDO();
$userId = (int) $_SESSION['user_id'];

// CSRF protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_token'];

// fetch user orders
$stmt = $pdo->prepare("
  SELECT o.id, o.created_at, o.total, o.status,
         (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
  FROM orders o
  WHERE o.customer_id = :uid
  ORDER BY o.created_at DESC
");
$stmt->execute([':uid' => $userId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Orders — IEMS</title>
<link rel="stylesheet" href="css/style.css">
<style>
  .order-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1.5rem;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  }
  .order-table th, .order-table td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #eee;
  }
  .order-table th {
    background: #f9fafb;
    font-weight: 600;
    color: #333;
  }
  .order-table tr:hover {
    background: #f3f4f6;
    transition: background 0.3s ease;
  }
  .btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    background: #2563eb;
    color: #fff;
    font-size: 0.9rem;
    text-decoration: none;
    margin: 0 3px;
  }
  .btn:hover { background: #1e3a8a; }
  .status-paid { color: #16a34a; font-weight: 600; }
  .status-pending { color: #ca8a04; font-weight: 600; }
  .status-cancelled { color: #dc2626; font-weight: 600; }
  .container {
    max-width: 1100px;
    margin: 2rem auto;
    background: #f9fafb;
    border-radius: 12px;
    padding: 2rem;
  }
  h1 {
    text-align: center;
    margin-bottom: 1rem;
    color: #111827;
  }
</style>
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
  <h1>My Orders</h1>

  <?php if (count($orders) === 0): ?>
    <p style="text-align:center;">No orders yet. Start shopping on the <a href="index.php">Home</a> page.</p>
  <?php else: ?>
    <table class="order-table">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Date</th>
          <th>Items</th>
          <th>Total (R)</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($orders as $o): ?>
        <tr>
          <td><?php echo (int)$o['id']; ?></td>
          <td><?php echo htmlspecialchars($o['created_at']); ?></td>
          <td><?php echo (int)$o['item_count']; ?></td>
          <td>R<?php echo number_format((float)$o['total'], 2); ?></td>
          <td class="status-<?php echo strtolower($o['status']); ?>">
            <?php echo htmlspecialchars($o['status']); ?>
          </td>
          <td>
            <a href="order_view.php?id=<?php echo (int)$o['id']; ?>" class="btn">View</a>
            <a href="order_edit.php?id=<?php echo (int)$o['id']; ?>" class="btn">Edit</a>
            <form method="post" action="order_delete.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel this order?');">
              <input type="hidden" name="order_id" value="<?php echo (int)$o['id']; ?>">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
              <button type="submit" class="btn" style="background:#dc2626;">Cancel</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
