<?php

session_start();
require '../helpers/security.php';

if(isset($_POST['product_id'])){
    if(!verify_csrf_token()) { header("Location: ../produits/list.php"); exit(); }
    $product_id = $_POST['product_id'];
    if(!is_numeric($product_id)) { header("Location: ../produits/list.php"); exit(); }
    $quantity = $_POST['quantity'];
    if(!is_numeric($quantity) || $quantity < 1) { $quantity = 1; }

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$product_id])){

        $_SESSION['cart'][$product_id] += $quantity;

    }else{

        $_SESSION['cart'][$product_id] = $quantity;

    }

    header("Location: cart.php");
    exit();

}else{

    header("Location: ../produits/list.php");
    exit();

}