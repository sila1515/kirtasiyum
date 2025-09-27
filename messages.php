<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Mesajları çek
$stmt = $pdo->prepare("
    SELECT m.*, 
           u1.name AS sender_name, 
           u2.name AS receiver_name
    FROM messages m
    JOIN users u1 ON m.sender_id = u1.id
    JOIN users u2 ON m.receiver_id = u2.id
    WHERE m.sender_id=? OR m.receiver_id=?
    ORDER BY m.created_at DESC
");
$stmt->execute([$user_id, $user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mesajlar - Okul 2.el Market</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
.container { max-width: 900px; margin: 0 auto; }
h2 { text-align: center; margin-bottom: 20px; }
.message-card { background: white; border-radius: 10px; padding: 15px; margin-bottom: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.message-header { display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 8px; }
.message-body { color: #555; }
.message-time { font-size: 12px; color: #888; }
.no-messages { text-align: center; color: #555; margin-top: 40px; }
</style>
</head>
<body>

<div class="container">
    <h2>Mesajlarım</h2>

    <?php if($messages): ?>
        <?php foreach($messages as $msg): ?>
            <div class="message-card">
                <div class="message-header">
                    <span>Gönderen: <?= htmlspecialchars($msg['sender_name']) ?></span>
                    <span>Alıcı: <?= htmlspecialchars($msg['receiver_name']) ?></span>
                </div>
                <div class="message-body"><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                <div class="message-time"><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="no-messages">Henüz mesajınız yok.</p>
    <?php endif; ?>
</div>

</body>
</html>
