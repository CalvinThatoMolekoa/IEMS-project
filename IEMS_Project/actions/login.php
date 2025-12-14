<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$pdo = getPDO();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['first_name'];
header("Location: /IEMS_Project/index.php");

    exit;
  } else {
    $message = "Invalid email or password.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | IEMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  body { font-family: Inter, sans-serif; background: #f9fafb; margin: 0; }
  .container { max-width: 400px; margin: 5rem auto; background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); }
  h2 { text-align: center; color: #2563eb; margin-bottom: 1.5rem; }
  form { display: flex; flex-direction: column; gap: 1rem; }
  input { padding: 0.8rem; border: 1px solid #ccc; border-radius: 8px; }
  .btn { background: #2563eb; color: #fff; border: none; padding: 0.8rem; border-radius: 8px; cursor: pointer; }
  .btn:hover { background: #1e3a8a; }
  .msg { text-align: center; color: red; margin-bottom: 1rem; }
  .link { text-align: center; margin-top: 1rem; }
</style>
</head>
<body>
<div class="container">
  <h2>Login</h2>
  <?php if($message): ?><p class="msg"><?= htmlspecialchars($message) ?></p><?php endif; ?>
  <?php if(isset($_GET['registered'])): ?><p class="msg" style="color:green;">Registration successful! Please log in.</p><?php endif; ?>
  <form method="POST" action="login.php">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" class="btn">Login</button>
  </form>
  <div class="link"><a href="register.php">Don’t have an account? Register</a></div>
</div>
</body>
</html>
