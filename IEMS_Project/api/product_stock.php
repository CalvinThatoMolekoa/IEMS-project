<?php
// api/product_stock.php?id=#
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if(!$id){ echo json_encode(['ok'=>false,'error'=>'Invalid id']); exit; }
try{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, stock FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if(!$r) echo json_encode(['ok'=>false,'error'=>'Not found']);
    else echo json_encode(['ok'=>true,'stock'=> (int)$r['stock']]);
} catch(PDOException $e){
    echo json_encode(['ok'=>false,'error'=>'Server error']);
}
?>