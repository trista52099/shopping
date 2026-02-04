<?php
require 'conn_db.php';
if ($_POST['nickname'] && !empty($_POST['products'])) {
    $nickname = htmlspecialchars($_POST['nickname']);
    $products = implode(',', $_POST['products']);  // "001,003,005"
    $stmt = $pdo->prepare("INSERT INTO orders (nickname, products) VALUES (?, ?)");
    $stmt->execute([$nickname, $products]);
    header('Location: view_orders.php');  // 跳後台
    exit;
} else {
    echo "請填暱稱並勾選商品！<br><a href='index.php'>回上頁</a>";
}
?>