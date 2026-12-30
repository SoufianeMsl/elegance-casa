<?php
session_start();
require '../CNX/db.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['count' => 0, 'ids' => []]);
    exit();
}

$userId = $_SESSION['user_id'];
$rows = $pdo->prepare("SELECT product_id FROM wishlist WHERE user_id = ?");
$rows->execute([$userId]);
$ids = $rows->fetchAll(PDO::FETCH_COLUMN);

echo json_encode(['count' => count($ids), 'ids' => array_map('intval', $ids)]);
