<?php
session_start();
if (!isset($_POST['food_id'])) {
    header("Location: cafe.php");
    exit();
}

$food_id = $_POST['food_id'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!in_array($food_id, $_SESSION['cart'])) {
    $_SESSION['cart'][] = $food_id;
}

header("Location: cafe.php");
exit();
?>
