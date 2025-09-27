<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? '';

// Arama ve kategori
$search = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';

// Ürünleri çek
$sql = "SELECT p.*, pi.image_path FROM products p LEFT JOIN product_images pi ON pi.product_id=p.id WHERE 1=1";
$params = [];

if($search){ $sql .= " AND p.title LIKE ?"; $params[] = "%$search%"; }
if($category){ $sql .= " AND p.category=?"; $params[] = $category; }

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kırtasiyum</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body{margin:0;font-family:Arial,sans-serif;background:#f5f5f5;}
.top-bar{display:flex;justify-content:space-between;align-items:center;padding:10px 20px;background:#fff;box-shadow:0 2px 10px rgba(0,0,0,0.1);position:sticky;top:0;z-index:100;flex-wrap:wrap;}
.logo{font-size:24px;font-weight:bold;color:#333;}
.top-buttons a, .ilan-ver, .cart a, .messages a, .settings-btn{margin-left:10px;padding:8px 15px;background:#007bff;color:white;border-radius:8px;text-decoration:none;transition:0.3s;font-weight:bold;}
.top-buttons a:hover, .ilan-ver:hover, .cart a:hover, .messages a:hover, .settings-btn:hover{background:#0056b3;}
.search-form input{padding:6px;border-radius:6px;border:1px solid #ccc;}
.search-form button{padding:6px 12px;border-radius:6px;border:none;background:#28a745;color:white;cursor:pointer;}
.profile-dropdown{position:relative;display:flex;align-items:center;gap:5px;cursor:pointer;}
.profile-circle{width:40px;height:40px;border-radius:50%;background:#007bff;color:white;display:flex;align-items:center;justify-content:center;font-weight:bold;}
.user-buttons{display:none;position:absolute;top:50px;left:0;background:white;border:1px solid #ccc;border-radius:8px;padding:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);flex-direction:column;min-width:160px;z-index:100;}
.user-buttons a{padding:5px 8px;color:#333;text-decoration:none;border-radius:5px;transition:0.2s;}
.user-buttons a:hover{background:#f0f0f0;}
.slider{position:relative;width:100%;height:300px;background: linear-gradient(135deg,#5bc0de,#28a745);display:flex;justify-content:center;align-items:center;color:white;}
.slider-text{background:rgba(0,0,0,0.5);padding:20px;border-radius:10px;text-align:center;}
.slider-text h1{font-size:24px;margin-bottom:15px;}
.btn{padding:10px 20px;background:#28a745;color:white;text-decoration:none;border-radius:8px;}
.categories{display:flex;justify-content:center;margin:20px;gap:10px;flex-wrap:wrap;}
.category{flex:1;min-width:150px;text-align:center;padding:20px;color:white;font-weight:bold;border-radius:10px;text-decoration:none;transition:0.3s;}
.category.forma{background:#5bc0de;}
.category.canta{background:#ffc107;}
.category.araç{background:#28a745;}
.category:hover{opacity:0.85;}
.products{display:flex;flex-wrap:wrap;gap:15px;margin:20px;justify-content:center;}
.product{background:white;border-radius:10px;padding:15px;width:220px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.1);transition:0.3s;}
.product:hover{transform:translateY(-5px);box-shadow:0 5px 15px rgba(0,0,0,0.2);}
.product img{width:100%;height:150px;object-fit:cover;border-radius:6px;}
.product p{margin:10px 0;font-weight:bold;font-size:14px;}
.product-buttons{display:flex;justify-content:space-between;gap:5px;margin-top:10px;}
.buy-btn,.cart-btn,.detail-btn{flex:1;padding:6px 0;border:none;border-radius:6px;cursor:pointer;font-weight:bold;font-size:13px;}
.buy-btn{background:#28a745;color:white;}
.cart-btn{background:#007bff;color:white;}
.detail-btn{background:#ffc107;color:white;}
.guest-message{text-align:center;margin:40px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);max-width:600px;}
.guest-message h2{color:#333;margin-bottom:15px;}
.guest-message p{color:#555;margin-bottom:20px;}
.guest-message a{text-decoration:none;padding:10px 20px;background:#007bff;color:white;border-radius:8px;transition:0.3s;}
.guest-message a:hover{background:#0056b3;}
.settings-btn{background:#6c757d;}
/* Responsive */
@media(max-width:900px){.top-bar{flex-direction:column;align-items:flex-start;gap:10px;}.search-form{width:100%;display:flex;flex-wrap:wrap;gap:5px;}.search-form input,.search-form button{flex:1 1 100%;}.products{flex-direction:column;}.categories{flex-direction:column;}}
@media(max-width:500px){.slider-text h1{font-size:18px;}}
</style>
</head>
<body>

<div class="top-bar">
    <div class="logo">Kırtasiyum</div>
    <?php if($user_id): ?>
    <form method="GET" class="search-form">
        <input type="text" name="q" placeholder="Ürün ara..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Ara</button>
    </form>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:5px;">
        <div class="profile-dropdown">
            <div class="profile-circle" id="profileBtn"><?= strtoupper(substr($user_name,0,1)) ?></div>
            <span id="profileText"><?= $user_name ?></span>
            <div class="user-buttons" id="userMenu">
                <a href="orders.php">Aldıklarım</a>
                <a href="orders.php?type=sattiklarim">Sattıklarım</a>
                <a href="logout.php">Çıkış Yap</a>
            </div>
        </div>
        <a href="add_product.php" class="ilan-ver" style="background:#ff5722;color:white;">İlan Ver</a>
        <a href="settings.php" class="settings-btn">Ayarlar ⚙️</a>
        <div class="cart"><a href="cart.php">🛒 Sepetim (<?= array_sum($_SESSION['cart'] ?? []) ?>)</a></div>
        <div class="messages"><a href="messages.php">💬 Mesajlar</a></div>
    </div>
    <?php else: ?>
    <div class="top-buttons">
        <a href="login.php">Giriş Yap</a>
        <a href="register.php">Üye Ol</a>
    </div>
    <?php endif; ?>
</div>

<div class="slider">
    <div class="slider-text">
        <h1>Formalar, kırtasiye ürünleri ve okulla ilgili her şeyi bulabileceğiniz Türkiye'nin en renkli 2.el okul marketi.</h1>
        <?php if(!$user_id): ?><a href="register.php" class="btn">Hemen Alışverişe Başla</a><?php endif; ?>
    </div>
</div>

<div class="categories">
    <a href="?category=formal" class="category forma">Okul Formaları</a>
    <a href="?category=canta" class="category canta">Çanta</a>
    <a href="?category=arac" class="category araç">Okul Araç Gereçleri</a>
</div>

<?php if($user_id && !empty($products)): ?>
<div class="products">
    <?php foreach($products as $product): ?>
    <div class="product">
        <img src="<?= $product['image_path'] ?? 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($product['title']) ?>">
        <p><?= htmlspecialchars($product['title']) ?></p>
        <p>₺<?= number_format($product['price'],2) ?></p>
        <div class="product-buttons">
            <form method="POST" action="cart.php" style="display:flex;gap:5px;width:100%;">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <button type="submit" name="buy" class="buy-btn">Satın Al</button>
                <button type="submit" name="add_cart" class="cart-btn">Sepete Ekle</button>
            </form>
            <a href="product_detail.php?id=<?= $product['id'] ?>" class="detail-btn">Detay</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php elseif(!$user_id): ?>
<div class="guest-message">
    <h2>Hoş Geldiniz!</h2>
    <p>Formalar, çantalar ve okul araç gereçlerini keşfetmek için lütfen giriş yapın veya üye olun.</p>
    <a href="login.php">Giriş Yap</a>
    <a href="register.php" style="background:#28a745;margin-left:10px;">Üye Ol</a>
</div>
<?php endif; ?>

<script>
// Hesabım açılır menü
const profileBtn = document.getElementById('profileBtn');
const profileText = document.getElementById('profileText');
const userMenu = document.getElementById('userMenu');
function toggleMenu(){ userMenu.style.display = (userMenu.style.display==='flex'?'none':'flex'); }
profileBtn?.addEventListener('click', toggleMenu);
profileText?.addEventListener('click', toggleMenu);
document.addEventListener('click', function(e){
    if(!profileBtn?.contains(e.target) && !profileText?.contains(e.target) && !userMenu?.contains(e.target)){
        if(userMenu) userMenu.style.display='none';
    }
});
</script>

</body>
</html>
