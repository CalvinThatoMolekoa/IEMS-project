<?php
require_once __DIR__ . '/../config/db.php';

$pdo = getPDO();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $first = trim($_POST['first_name']);
  $last = trim($_POST['last_name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  if (!$first || !$email || !$password) {
    $message = "All fields are required.";
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, 'customer')");
    try {
      $stmt->execute([$first, $last, $email, $hash]);
      header("Location: login.php?registered=1");
      exit;
    } catch (PDOException $e) {
      $message = "Email already exists.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | IEMS</title>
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
  <h2>Create Account</h2>
  <?php if($message): ?><p class="msg"><?= htmlspecialchars($message) ?></p><?php endif; ?>
  <form method="POST" action="register.php">
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" class="btn">Register</button>
  </form>
  <div class="link"><a href="login.php">Already have an account? Login</a></div>
</div>
</body>
</html>
