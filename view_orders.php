<?php
require 'conn_db.php';
$stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 20");
?>
<!DOCTYPE html>
<html>
<head><title>訂單後台</title></head>
<body>
<h2>最新訂單</h2>
<table border="1" style="border-collapse:collapse;">
    <tr><th>ID</th><th>暱稱</th><th>商品 ID</th><th>時間</th></tr>
    <?php while($row = $stmt->fetch()): 
        $prods = explode(',', $row['products']);
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['nickname']); ?></td>
        <td><?php echo htmlspecialchars($row['products']); ?> 
            (<?php echo count($prods); ?> 項)</td>
        <td><?php echo $row['order_time']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<br><a href="index.php">新增訂單</a>
</body>
</html>