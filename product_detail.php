<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? null;

$product_id = $_GET['id'] ?? null;
if(!$product_id){
    header("Location: index.php");
    exit;
}

// Ürün bilgisi
$stmt = $pdo->prepare("SELECT p.*, pi.image_path 
                       FROM products p 
                       LEFT JOIN product_images pi ON pi.product_id = p.id 
                       WHERE p.id=? LIMIT 1");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product){
    echo "<p>Ürün bulunamadı.</p>";
    exit;
}

// Yorum ekleme
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment']) && $user_id){
    $comment = trim($_POST['comment']);
    $rating = (int)($_POST['rating'] ?? 5);
    if($comment !== "" && $rating >= 1 && $rating <= 5){
        $insert = $pdo->prepare("
            INSERT INTO comments (product_id, user_id, comment, rating, created_at) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        $insert->execute([$product_id, $user_id, $comment, $rating]);
    }
    header("Location: product_detail.php?id=" . $product_id);
    exit;
}

// Yorumları çek
$stmt = $pdo->prepare("
    SELECT c.comment, c.created_at, c.rating, u.name AS user_name
    FROM comments c 
    JOIN users u ON u.id = c.user_id 
    WHERE c.product_id=? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$product_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['title']) ?> - Detay</title>
<style>
body { font-family: Arial,sans-serif; background:#f5f5f5; padding:20px; }
.container { max-width:900px; margin:0 auto; background:white; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
.product-img { width:100%; max-height:400px; object-fit:cover; border-radius:10px; }
.product-info { margin-top:20px; }
.product-info h2 { margin-bottom:10px; }
.product-info p { margin:6px 0; }
.actions { margin-top:20px; display:flex; gap:10px; }
.actions form, .actions a { flex:1; text-align:center; }
.actions button, .actions a { padding:10px 0; border:none; border-radius:8px; font-weight:bold; text-decoration:none; cursor:pointer; }
.buy-btn { background:#28a745; color:white; }
.cart-btn { background:#007bff; color:white; }
.comments { margin-top:40px; }
.comment { border-bottom:1px solid #eee; padding:10px 0; }
.comment strong { color:#007bff; }
.comment small { color:#888; font-size:12px; }
.rating { color: #ffc107; font-weight:bold; }
textarea { width:100%; height:80px; border-radius:8px; border:1px solid #ccc; padding:10px; resize:none; }
.comment-form button { margin-top:10px; background:#ff5722; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; }
.comment-form select { padding:6px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc; }
</style>
</head>
<body>

<div class="container">
    <img src="<?= $product['image_path'] ?? 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="product-img">
    
    <div class="product-info">
        <h2><?= htmlspecialchars($product['title']) ?></h2>
        <p><strong>Fiyat:</strong> ₺<?= number_format($product['price'],2) ?></p>
        <p><strong>Kategori:</strong> <?= htmlspecialchars($product['category']) ?></p>
        <p><strong>Açıklama:</strong><br> <?= nl2br(htmlspecialchars($product['description'] ?? 'Açıklama yok')) ?></p>
    </div>

    <?php if($user_id): ?>
    <div class="actions">
        <form method="POST" action="cart.php">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button type="submit" name="buy" class="buy-btn">Satın Al</button>
        </form>
        <form method="POST" action="cart.php">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button type="submit" name="add_cart" class="cart-btn">Sepete Ekle</button>
        </form>
    </div>
    <?php else: ?>
        <p>Ürünü satın almak için lütfen <a href="login.php">giriş yapın</a>.</p>
    <?php endif; ?>

    <!-- Yorumlar -->
    <div class="comments">
        <h3>Yorumlar</h3>
        <?php if($user_id): ?>
        <form method="POST" class="comment-form">
            <label>Yıldız Seçin:</label>
            <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>
            <textarea name="comment" placeholder="Yorum yaz..." required></textarea>
            <button type="submit">Gönder</button>
        </form>
        <?php else: ?>
            <p>Yorum yapmak için <a href="login.php">giriş yapın</a>.</p>
        <?php endif; ?>

        <?php if($comments): ?>
            <?php foreach($comments as $c): ?>
                <div class="comment">
                    <strong><?= htmlspecialchars($c['user_name']) ?></strong> 
                    <span class="rating"><?= str_repeat('⭐', $c['rating']) ?></span><br>
                    <small><?= $c['created_at'] ?></small>
                    <p><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Henüz yorum yapılmamış.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
