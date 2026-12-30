<?php
session_start();
require '../helpers/security.php';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])){
    if(!verify_csrf_token()) { header("Location: cart.php"); exit(); }
    $id = $_POST['id'];
    if(!is_numeric($id)) { header("Location: cart.php"); exit(); }
    unset($_SESSION['cart'][$id]);
}
header("Location: cart.php");
exit();