<?php
require 'conn_db.php';
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id");
} catch (PDOException $e) {
    die("查詢失敗: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head><title>購物車</title></head>
<body>
<form method="POST" action="submit.php">
    <label>暱稱: <input type="text" name="nickname" required></label><br><br>
    <?php while($row = $stmt->fetch()): ?>
        <label>
            <input type="checkbox" name="products[]" value="<?php echo htmlspecialchars($row['id']); ?>">
            <?php echo htmlspecialchars($row['name']); ?> (NT$<?php echo $row['price']; ?>)
            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" width="100" 
                 alt="<?php echo htmlspecialchars($row['name']); ?>" 
                 onerror="console.log('圖壞: <?php echo $row['image_url']; ?>');">
        </label><br>
    <?php endwhile; ?>
    <button type="submit">送出訂單</button>
</form>
</body>
</html>