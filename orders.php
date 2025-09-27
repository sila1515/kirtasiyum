<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $_GET['type'] ?? 'aldiklarim';

$orders = [];

if($type === 'aldiklarim'){
    // Aldıklarım: orders tablosundan kullanıcıya ait
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif($type === 'sattiklarim'){
    // Sattıklarım: products tablosundan kullanıcıya ait ürünler
    $stmt = $pdo->prepare("SELECT id, title AS product_title, price, image_path, created_at, 'Satıldı' AS status 
                           FROM products WHERE user_id=? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>İşlemlerim - Okul 2.el Market</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body { background:#f0f2f5; font-family:Arial,sans-serif; padding:20px; }
.container { max-width:900px; margin:0 auto; background:white; padding:20px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
nav { display:flex; justify-content:center; margin-bottom:20px; gap:10px; }
nav a { padding:10px 15px; text-decoration:none; background:#007bff; color:white; border-radius:8px; transition:0.3s; }
nav a.active, nav a:hover { background:#0056b3; }
.order-item { display:flex; justify-content:space-between; align-items:center; padding:10px; border-bottom:1px solid #ddd; }
.order-item:last-child { border-bottom:none; }
.order-item img { width:80px; height:80px; object-fit:cover; border-radius:8px; }
.order-info { flex:1; margin-left:15px; }
.order-info p { margin:5px 0; }
.status { font-weight:bold; }
</style>
</head>
<body>

<div class="container">
    <h2>İşlemlerim</h2>
    <nav>
        <a href="?type=aldiklarim" class="<?= $type==='aldiklarim'?'active':'' ?>">Aldıklarım</a>
        <a href="?type=sattiklarim" class="<?= $type==='sattiklarim'?'active':'' ?>">Sattıklarım</a>
    </nav>

    <?php if($orders): ?>
        <?php foreach($orders as $o): ?>
            <div class="order-item">
                <img src="<?= $o['image_path'] ?? 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($o['product_title'] ?? 'Ürün') ?>">
                <div class="order-info">
                    <p><strong><?= htmlspecialchars($o['product_title'] ?? 'Ürün') ?></strong></p>
                    <p>Fiyat: ₺<?= number_format($o['price'] ?? 0,2) ?></p>
                    <p class="status">Durum: <?= $o['status'] ?? 'Beklemede' ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Gösterilecek işlem yok.</p>
    <?php endif; ?>
</div>

</body>
</html>
