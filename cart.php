<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Sepete ürün ekleme
if(isset($_POST['add_cart']) && isset($_POST['product_id'])){
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)($_POST['quantity'] ?? 1);

    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    header("Location: cart.php");
    exit;
}

// Miktar güncelleme
if(isset($_POST['update_cart']) && isset($_POST['product_id'])){
    $product_id = (int)$_POST['product_id'];
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    $_SESSION['cart'][$product_id] = $quantity;
    header("Location: cart.php");
    exit;
}

// Ürün silme
if(isset($_POST['remove_cart']) && isset($_POST['product_id'])){
    $product_id = (int)$_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit;
}

// Sepetteki ürünleri çek
$products_in_cart = [];
$total = 0;

if(!empty($_SESSION['cart'])){
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products_in_cart = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($products_in_cart as $p){
        $total += $p['price'] * $_SESSION['cart'][$p['id']];
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Sepetim - Okul 2.el Market</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body { background:#f0f2f5; font-family:Arial,sans-serif; padding:20px; }
.cart-container { max-width:900px; margin:0 auto; background:white; padding:20px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
.cart-container h2 { text-align:center; margin-bottom:20px; }
.cart-item { display:flex; justify-content:space-between; align-items:center; padding:10px; border-bottom:1px solid #ddd; }
.cart-item:last-child { border-bottom:none; }
.cart-item img { width:80px; height:80px; object-fit:cover; border-radius:8px; }
.cart-item-info { flex:1; margin-left:15px; }
.cart-item-info p { margin:5px 0; }
.cart-item button { padding:5px 10px; border:none; border-radius:8px; cursor:pointer; }
.remove-btn { background:#dc3545; color:white; }
.update-btn { background:#007bff; color:white; }
.checkout-btn { display:block; width:100%; margin-top:20px; padding:12px; background:#28a745; color:white; border:none; border-radius:10px; font-size:16px; cursor:pointer; }
.checkout-btn:hover { background:#218838; }
.quantity-input { width:50px; padding:5px; border-radius:5px; border:1px solid #ccc; text-align:center; }
.empty-cart { text-align:center; color:#555; margin-top:40px; font-size:18px; }
</style>
</head>
<body>

<div class="cart-container">
    <h2>🛒 Sepetim</h2>

    <?php if($products_in_cart): ?>
        <?php foreach($products_in_cart as $p): ?>
            <div class="cart-item">
                <img src="<?= $p['image_path'] ?? 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($p['title']) ?>">
                <div class="cart-item-info">
                    <p><b><?= htmlspecialchars($p['title']) ?></b></p>
                    <p>₺<?= number_format($p['price'],2) ?> x 
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <input type="number" name="quantity" value="<?= $_SESSION['cart'][$p['id']] ?>" min="1" class="quantity-input">
                            <button type="submit" name="update_cart" class="update-btn">Güncelle</button>
                        </form>
                    </p>
                </div>
                <p><b>₺<?= number_format($p['price']*$_SESSION['cart'][$p['id']],2) ?></b></p>
                <form method="POST" style="margin-left:10px;">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <button type="submit" name="remove_cart" class="remove-btn">❌</button>
                </form>
            </div>
        <?php endforeach; ?>
        <h3 style="text-align:right;">Toplam: ₺<?= number_format($total,2) ?></h3>
        <form method="POST" action="checkout.php">
            <button type="submit" class="checkout-btn">Sepeti Onayla</button>
        </form>
    <?php else: ?>
        <p class="empty-cart">Sepetinizde ürün bulunmamaktadır.</p>
        <p style="text-align:center; margin-top:15px;">
            <a href="index.php">Alışverişe devam et →</a>
        </p>
    <?php endif; ?>
</div>

</body>
</html>
