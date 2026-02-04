<?php
$dsn = "mysql:host=127.0.0.1;port=3306;dbname=shopping_db;charset=utf8mb4";  // 調整 port/db
$user = "root";
$password = "";
try {
    $pdo = new PDO($dsn, $user, $password);  // 定義 $pdo
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("連線失敗: " . $e->getMessage());
}
date_default_timezone_set("Asia/Taipei");
?>