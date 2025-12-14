<header style="background:#2563eb;color:#fff;padding:15px;margin-bottom:20px;">
  <div style="max-width:1200px;margin:auto;display:flex;justify-content:space-between;align-items:center;">
    <h2 style="margin:0;">IEMS</h2>
    <nav>
      <a href="/IEMS_Project/index.php" style="color:#fff;margin-right:15px;text-decoration:none;">Home</a>
      <a href="/IEMS_Project/orders.php" style="color:#fff;margin-right:15px;text-decoration:none;">My Orders</a>
      <a href="/IEMS_Project/cart.php" style="color:#fff;margin-right:15px;text-decoration:none;">Cart</a>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="/IEMS_Project/actions/logout.php" style="color:#fff;text-decoration:none;">Logout</a>
      <?php else: ?>
        <a href="/IEMS_Project/actions/login.php" style="color:#fff;text-decoration:none;">Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
