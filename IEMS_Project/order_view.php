<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: actions/login.php');
    exit();
}
$pdo = getPDO();
$userId = (int) $_SESSION['user_id'];
$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($orderId <= 0) { header('Location: orders.php'); exit(); }

// Fetch order and ensure it belongs to the user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) { header('Location: orders.php'); exit(); }
if ($order['customer_id'] != $userId && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    die('Unauthorized');
}

// fetch items
$stmt = $pdo->prepare("
  SELECT oi.id, oi.product_id, oi.unit_price, oi.quantity, p.name, p.image_path
  FROM order_items oi
  LEFT JOIN products p ON p.id = oi.product_id
  WHERE oi.order_id = :oid
");
$stmt->execute([':oid' => $orderId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order #<?php echo (int)$orderId; ?> — IEMS</title>
<link rel="stylesheet" href="css/style.css">
  <style>
    body {
      background: #f8fafc;
      font-family: "Inter", sans-serif;
      color: #1e293b;
      margin: 0;
    }

    h1 {
      text-align: center;
      margin: 2rem 0;
      font-size: 1.8rem;
      color: #2563eb;
    }

    .container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 1.5rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.05);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 14px;
      text-align: center;
      font-size: 0.95rem;
    }

    th {
      background: #2563eb;
      color: white;
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 0.05rem;
    }

    tr:nth-child(even) { background: #f1f5f9; }
    tr:hover { background: #e2e8f0; }

    .status {
      padding: 5px 12px;
      border-radius: 6px;
      font-weight: 600;
      display: inline-block;
      color: #fff;
    }
    .status.PENDING { background: #f59e0b; }
    .status.PAID { background: #16a34a; }
    .status.SHIPPED { background: #3b82f6; }
    .status.CANCELLED { background: #dc2626; }

    
    .btn {
      background: #2563eb;
      color: white;
      border: none;
      border-radius: 6px;
      padding: 7px 14px;
      cursor: pointer;
      text-decoration: none;
      font-size: 0.9rem;
      transition: background 0.2s ease, transform 0.1s ease;
      display: inline-block;
    }
    .btn:hover { background: #1e3a8a; transform: translateY(-2px); }

    .btn.cancel {
      background: #dc2626;
    }
    .btn.cancel:hover { background: #991b1b; }

    p.no-orders {
      text-align: center;
      color: #64748b;
      font-size: 1rem;
      margin: 2rem 0;
    }

    @media (max-width: 768px) {
      th, td {
        font-size: 0.85rem;
        padding: 8px;
      }
      h1 { font-size: 1.4rem; }
    }
  </style>
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
  <h1>Order #<?php echo (int)$orderId; ?></h1>
  <p><strong>Date:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
  <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
  <p><strong>Total:</strong> R<?php echo number_format((float)$order['total'], 2); ?></p>

  <h2>Items</h2>
  <table style="width:100%;border-collapse:collapse;">
    <thead><tr><th>Product</th><th>Unit</th><th>Qty</th><th>Line Total</th></tr></thead>
    <tbody>
      <?php foreach($items as $it): ?>
        <tr>
          <td>
            <?php if (!empty($it['image_path'])): ?>
              <img src="<?php echo htmlspecialchars($it['image_path']); ?>" alt="" style="height:40px;margin-right:8px;vertical-align:middle;">
            <?php endif; ?>
            <?php echo htmlspecialchars($it['name']); ?>
          </td>
          <td>R<?php echo number_format((float)$it['unit_price'], 2); ?></td>
          <td><?php echo (int)$it['quantity']; ?></td>
          <td>R<?php echo number_format((float)$it['unit_price'] * (int)$it['quantity'], 2); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p><a href="orders.php" class="btn">Back to Orders</a></p>
  
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
