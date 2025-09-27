<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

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

$errors = [];
$success = '';

if(isset($_POST['checkout'])){
    $payment_method = $_POST['payment_method'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $card_number = trim($_POST['card_number'] ?? '');
    $card_expiry = trim($_POST['card_expiry'] ?? '');
    $card_cvc = trim($_POST['card_cvc'] ?? '');

    // Doğrulama
    if(!$payment_method){
        $errors[] = "Ödeme yöntemi seçin.";
    }
    if(!$name || !$surname || !$address || !$phone){
        $errors[] = "İsim, soyisim, adres ve telefon zorunludur.";
    }
    if($payment_method === 'card' && (!$card_number || !$card_expiry || !$card_cvc)){
        $errors[] = "Kart bilgilerini eksiksiz girin.";
    }

    if(empty($errors) && $products_in_cart){
        // Sipariş kaydı
        $tracking_code = strtoupper(uniqid('KARGO'));
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, payment_method, name, surname, address, phone, created_at, tracking_code) 
            VALUES (?,?,?,?,?,?,NOW(),?)
        ");
        $stmt->execute([$user_id, $payment_method, $name, $surname, $address, $phone, $tracking_code]);

        $order_id = $pdo->lastInsertId();

        // Sipariş ürünlerini kaydet
        $stmt2 = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
        foreach($products_in_cart as $p){
            $stmt2->execute([$order_id, $p['id'], $_SESSION['cart'][$p['id']], $p['price']]);
        }

        // Sepeti temizle
        $_SESSION['cart'] = [];
        $success = "Siparişiniz başarıyla oluşturuldu! 📦 Kargo Kodunuz: <b>$tracking_code</b>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Ödeme - Okul 2.el Market</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body { background:#f0f2f5; font-family:Arial,sans-serif; padding:20px; }
.container { max-width:800px; margin:0 auto; background:white; padding:25px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
h2 { text-align:center; margin-bottom:20px; }
.cart-item { display:flex; justify-content:space-between; align-items:center; padding:10px; border-bottom:1px solid #ddd; }
.cart-item img { width:80px; height:80px; object-fit:cover; border-radius:8px; }
.cart-item-info { flex:1; margin-left:15px; }
.cart-item-info p { margin:5px 0; }
.total { text-align:right; font-weight:bold; margin-top:10px; font-size:18px; }
form input, form select { width:100%; padding:8px; margin:5px 0 15px 0; border-radius:6px; border:1px solid #ccc; }
form button { padding:12px; background:#28a745; color:white; border:none; border-radius:10px; font-size:16px; cursor:pointer; width:100%; }
form button:hover { background:#218838; }
.error { background:#dc3545; color:white; padding:10px; border-radius:6px; margin-bottom:15px; }
.success { background:#28a745; color:white; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center; }
</style>
</head>
<body>

<div class="container">
    <h2>Sepetiniz ve Ödeme</h2>

    <?php if($errors): ?>
        <div class="error"><?= implode('<br>',$errors) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success"><?= $success ?></div>
        <p style="text-align:center;"><a href="index.php">Ana sayfaya dön</a></p>
    <?php endif; ?>

    <?php if($products_in_cart && !$success): ?>
        <h3>Sepetiniz</h3>
        <?php foreach($products_in_cart as $p): ?>
            <div class="cart-item">
                <img src="<?= $p['image_path'] ?? 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($p['title']) ?>">
                <div class="cart-item-info">
                    <p><?= htmlspecialchars($p['title']) ?></p>
                    <p>₺<?= number_format($p['price'],2) ?> x <?= $_SESSION['cart'][$p['id']] ?></p>
                </div>
                <p>₺<?= number_format($p['price']*$_SESSION['cart'][$p['id']],2) ?></p>
            </div>
        <?php endforeach; ?>
        <div class="total">Toplam: ₺<?= number_format($total,2) ?></div>

        <form method="POST">
            <h3>Ödeme Bilgileri</h3>
            <select name="payment_method" required>
                <option value="">Ödeme Yöntemi Seçin</option>
                <option value="card" <?= isset($_POST['payment_method']) && $_POST['payment_method']==='card'?'selected':'' ?>>Kart ile Ödeme</option>
                <option value="cod" <?= isset($_POST['payment_method']) && $_POST['payment_method']==='cod'?'selected':'' ?>>Kapıda Ödeme</option>
            </select>
            <input type="text" name="name" placeholder="İsim" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            <input type="text" name="surname" placeholder="Soyisim" value="<?= htmlspecialchars($_POST['surname'] ?? '') ?>" required>
            <input type="text" name="address" placeholder="Adres" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>" required>
            <input type="text" name="phone" placeholder="Telefon" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>

            <div id="card-info">
                <input type="text" name="card_number" placeholder="Kart Numarası" value="<?= htmlspecialchars($_POST['card_number'] ?? '') ?>">
                <input type="text" name="card_expiry" placeholder="Son Kullanma Tarihi (AA/YY)" value="<?= htmlspecialchars($_POST['card_expiry'] ?? '') ?>">
                <input type="text" name="card_cvc" placeholder="CVC" value="<?= htmlspecialchars($_POST['card_cvc'] ?? '') ?>">
            </div>

            <button type="submit" name="checkout">Siparişi Tamamla</button>
        </form>
    <?php elseif(empty($products_in_cart) && !$success): ?>
        <p>Sepetiniz boş.</p>
    <?php endif; ?>
</div>

<script>
// Kart bilgilerini sadece ödeme yöntemi "Kart" seçilince göster
const paymentSelect = document.querySelector('select[name="payment_method"]');
const cardInfo = document.getElementById('card-info');

function toggleCardInfo(){
    if(paymentSelect.value === 'card'){
        cardInfo.style.display = 'block';
    } else {
        cardInfo.style.display = 'none';
    }
}
paymentSelect.addEventListener('change', toggleCardInfo);
toggleCardInfo();
</script>

</body>
</html>
