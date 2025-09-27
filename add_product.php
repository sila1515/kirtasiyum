<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? '';

if(!$user_id){
    header("Location: login.php");
    exit;
}

// Sabit kategoriler
$categories = [
    ['id'=>'formal','name'=>'Okul Formaları'],
    ['id'=>'canta','name'=>'Çanta'],
    ['id'=>'arac','name'=>'Okul Araç Gereçleri']
];

// Form gönderildiğinde
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'] ?? '';
    $price = $_POST['price'] ?? '';
    $category = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';

    // Basit resim yükleme
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $filename = 'uploads/'.time().'_'.basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $filename);
    } else {
        $filename = null;
    }

    $stmt = $pdo->prepare("INSERT INTO products (user_id, title, price, category, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $title, $price, $category, $description]);
    $product_id = $pdo->lastInsertId();

    if($filename){
        $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)");
        $stmt->execute([$product_id, $filename]);
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>İlan Ver - Okul 2.el Market</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body { font-family: Arial,sans-serif; background:#f5f5f5; margin:0; padding:0; }
.container { max-width:600px; margin:40px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 2px 15px rgba(0,0,0,0.1); }
h2 { text-align:center; margin-bottom:20px; }
form { display:flex; flex-direction:column; gap:15px; }
input, select, textarea { padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
button { padding:12px; background:#28a745; color:white; border:none; border-radius:8px; cursor:pointer; font-size:16px; transition:0.3s; }
button:hover { background:#218838; }
</style>
</head>
<body>

<div class="container">
    <h2>Yeni Ürün İlanı Ver</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Ürün Başlığı" required>
        <input type="number" name="price" placeholder="Fiyat (₺)" step="0.01" required>
        <select name="category" required>
            <option value="">Kategori Seçin</option>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <textarea name="description" placeholder="Ürün Açıklaması" rows="4"></textarea>
        <input type="file" name="image" accept="image/*">
        <button type="submit">İlanı Yayınla</button>
    </form>
</div>

</body>
</html>
