<?php
session_start();
require '../CNX/db.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['status' => 'login_required', 'message' => 'Connectez-vous pour ajouter à vos favoris']);
    exit();
}

$userId = $_SESSION['user_id'];
$productId = intval($_POST['product_id'] ?? 0);

if($productId <= 0){
    echo json_encode(['status' => 'error', 'message' => 'Produit invalide']);
    exit();
}

$check = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
$check->execute([$userId, $productId]);

if($check->fetch()){
    $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$userId, $productId]);
    echo json_encode(['status' => 'removed', 'message' => 'Retiré des favoris']);
} else {
    $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$userId, $productId]);
    echo json_encode(['status' => 'added', 'message' => 'Ajouté aux favoris']);
}
