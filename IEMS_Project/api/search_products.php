<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');

try {
  $pdo = getPDO();
  if ($q === '') {
    $stmt = $pdo->query("SELECT id, name, price, image_path FROM products ORDER BY created_at DESC LIMIT 20");
  } else {
    $stmt = $pdo->prepare("SELECT id, name, price, image_path FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY created_at DESC");
    $search = "%{$q}%";
    $stmt->execute([$search, $search]);
  }

  $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['success' => true, 'products' => $products]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>