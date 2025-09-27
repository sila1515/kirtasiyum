<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
if(!$user_id){
    header("Location: login.php");
    exit;
}

// Kullanıcı bilgilerini al
$stmt = $pdo->prepare("SELECT name, email, username,
    COALESCE(email_pref, 1) AS email_pref 
    FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Form gönderildiğinde güncelle
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $username = $_POST['username'] ?? '';
    $email_pref = isset($_POST['email_pref']) ? 1 : 0;

    $update = $pdo->prepare("UPDATE users SET name=?, email=?, username=?, email_pref=? WHERE id=?");
    $update->execute([$name, $email, $username, $email_pref, $user_id]);
    
    $msg = "Ayarlar güncellendi!";
    // Güncel bilgileri tekrar çek
    $user['name'] = $name;
    $user['email'] = $email;
    $user['username'] = $username;
    $user['email_pref'] = $email_pref;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ayarlar - Kırtasiyum</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f5f5;margin:0;padding:0;}
.container{max-width:500px;margin:50px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);}
h2{margin-bottom:20px;color:#333;}
label{display:block;margin-top:15px;color:#555;}
input[type=text], input[type=email]{width:100%;padding:8px;margin-top:5px;border:1px solid #ccc;border-radius:6px;}
input[type=checkbox]{margin-top:10px;}
button{margin-top:20px;padding:10px 15px;background:#28a745;color:white;border:none;border-radius:6px;cursor:pointer;}
.msg{margin-bottom:15px;color:green;}
</style>
</head>
<body>
<div class="container">
    <h2>Kullanıcı Ayarları</h2>
    <?php if(!empty($msg)) echo "<div class='msg'>{$msg}</div>"; ?>
    <form method="POST">
        <label>Ad Soyad</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

        <label>E-posta</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Kullanıcı Adı</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label>
            <input type="checkbox" name="email_pref" <?= $user['email_pref'] ? 'checked' : '' ?>> E-posta bildirimlerini al
        </label>

        <button type="submit">Güncelle</button>
    </form>
</div>
</body>
</html>
