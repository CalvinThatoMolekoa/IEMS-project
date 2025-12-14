<?php
session_start();
require_once __DIR__ . '/config/db.php';



 if (!empty($_SESSION['flash_success'])): ?>
  <div class="flash success"><?php echo htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
  <div class="flash error"><?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
<?php endif; 

try {
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT id, name, price, image_path FROM products ORDER BY created_at DESC LIMIT 20');
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    die('<h2 style="text-align:center;color:red;">Database Error</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">


<meta name="viewport" content="width=device-width, initial-scale=1">
<title>IEMS | Home</title>
<link rel="stylesheet" href="css/style.css">


</head>

<body>
<header>
  <div class="header-inner">
    <div class="logo">IEMS</div>
    <nav>
      <a href="/IEMS_Project/index.php">Home</a>
      <a href="/IEMS_Project/cart.php">Cart (<?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)</a>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="/IEMS_Project/orders.php">My Orders</a>
        <a href="/IEMS_Project/actions/logout.php">Logout</a>
      <?php else: ?>
        <a href="/IEMS_Project/actions/login.php">Login</a>
        <a href="/IEMS_Project/actions/register.php">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main>
  <h2>Explore Our Latest Electronics</h2>
  <section id="product-list">
    <?php if ($products && count($products) > 0): ?>
      <?php foreach($products as $p): ?>
        <article class="card">
          <img src="<?php echo htmlspecialchars($p['image_path']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
          <div class="card-body">
            <h3><?php echo htmlspecialchars($p['name']); ?></h3>
            <div class="price">R<?php echo number_format($p['price'], 2); ?></div>
            <button class="btn add-to-cart" data-product-id="<?php echo $p['id']; ?>">Add to Cart</button>
          </div>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="empty-state">No products found.</div>
    <?php endif; ?>
  </section>
</main>
<footer>
  &copy; <?php echo date('Y'); ?> Integrated E-Commerce Management System (IEMS)
</footer>
<script src="/IEMS_Project/js/app.js"></script>

    </body>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const buttons = document.querySelectorAll(".add-to-cart");
  buttons.forEach(btn => {
    btn.addEventListener("click", () => {
      const id = btn.dataset.productId;
      btn.disabled = true;
      btn.textContent = "Adding...";
      fetch("/IEMS_Project/api/cart_add.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: id })
      })
      .then(res => {
        if (!res.ok) throw new Error("HTTP " + res.status);
        return res.json();
      })
      .then(data => {
        if (data.success) {
          btn.textContent = "Added!";
          btn.style.backgroundColor = "#16a34a";
          setTimeout(() => { location.reload(); }, 800);
        } else {
          alert("❌ " + (data.error || "Error adding to cart"));
          btn.disabled = false;
          btn.textContent = "Add to Cart";
        }
      })
      .catch(err => {
        console.error(err);
        alert("⚠️ Network Err
