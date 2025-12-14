<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method Not Allowed']);
  exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!isset($data['id'])) {
  http_response_code(400);
  echo json_encode(['error' => 'Missing product ID']);
  exit;
}

$id = (int)$data['id'];

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_SESSION['cart'][$id])) {
  $_SESSION['cart'][$id]++;
} else {
  $_SESSION['cart'][$id] = 1;
}

echo json_encode([
  'success' => true,
  'message' => 'Added to cart successfully',
  'cartCount' => array_sum($_SESSION['cart'])
]);
exit;
?>
