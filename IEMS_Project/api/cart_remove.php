<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method Not Allowed']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'])) {
  http_response_code(400);
  echo json_encode(['error' => 'Missing product ID']);
  exit;
}

$id = (int)$data['id'];

if (!isset($_SESSION['cart'][$id])) {
  http_response_code(404);
  echo json_encode(['error' => 'Item not found in cart']);
  exit;
}

unset($_SESSION['cart'][$id]);

echo json_encode([
  'success' => true,
  'message' => 'Item removed successfully',
  'cartCount' => array_sum($_SESSION['cart'])
]);
exit;
?>
