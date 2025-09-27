<?php
session_start();
require 'config.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->rowCount() > 0){
        $error = "Bu e-posta zaten kayıtlı.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
        $stmt->execute([$name, $email, $password]);
        $success = "Kayıt başarılı. Giriş yapabilirsiniz.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Üye Ol - Okul 2.el Market</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body {
    background: #f0f2f5;
    font-family: 'Arial', sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.form-container {
    background:white;
    padding:40px 30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    width:100%;
    max-width:400px;
}

.form-container h2 {
    text-align:center;
    margin-bottom:25px;
    color:#333;
}

.form-container input {
    width:100%;
    padding:12px 15px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}
.form-container input:focus {
    border-color:#007bff;
    box-shadow:0 0 5px rgba(0,123,255,0.3);
}

.form-container button {
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    transition:0.3s;
}
.form-container button:hover {
    background:#1e7e34;
}

.error { color:red; margin-bottom:10px; text-align:center; }
.success { color:green; margin-bottom:10px; text-align:center; }

.form-container p {
    text-align:center;
    margin-top:15px;
}
.form-container a {
    color:#007bff;
    text-decoration:none;
}
.form-container a:hover { text-decoration:underline; }
</style>
</head>
<body>

<div class="form-container">
    <h2>Üye Ol</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Ad Soyad" required>
        <input type="email" name="email" placeholder="E-posta" required>
        <input type="password" name="password" placeholder="Şifre" required>
        <button type="submit" name="register">Kayıt Ol</button>
    </form>
    <p>Zaten üye misiniz? <a href="login.php">Giriş Yap</a></p>
</div>

</body>
</html>
