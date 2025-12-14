<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: actions/login.php');
    exit();
}

$pdo = getPDO();
$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int) $_POST['order_id'];
    $csrf = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrf)) {
        die('Invalid request');
    }

    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id AND customer_id = :uid");
    $stmt->execute([':id' => $orderId, ':uid' => $userId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) die('Unauthorized access');
    if ($order['status'] !== 'PENDING') die('Only pending orders can be cancelled.');

    $update = $pdo->prepare("UPDATE orders SET status = 'CANCELLED', updated_at = NOW() WHERE id = :id");
    $update->execute([':id' => $orderId]);

    header("Location: orders.php?msg=Order cancelled successfully");
    exit();
}
?>
