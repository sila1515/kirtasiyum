<?php
session_start();
require 'config.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: index.php");
        exit;
    } else {
        $error = "E-posta veya şifre yanlış.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Giriş Yap - Okul 2.el Market</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
/* Genel sayfa */
body {
    background: #f0f2f5;
    font-family: 'Arial', sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* Form konteyneri */
.form-container {
    background:white;
    padding:40px 30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    width:100%;
    max-width:400px;
}

/* Başlık */
.form-container h2 {
    text-align:center;
    margin-bottom:25px;
    color:#333;
}

/* Input alanları */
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

/* Buton */
.form-container button {
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    transition:0.3s;
}
.form-container button:hover {
    background:#0056b3;
}

/* Hata ve başarı mesajları */
.error { color:red; margin-bottom:10px; text-align:center; }
.success { color:green; margin-bottom:10px; text-align:center; }

/* Alt link */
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
    <h2>Giriş Yap</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="E-posta" required>
        <input type="password" name="password" placeholder="Şifre" required>
        <button type="submit" name="login">Giriş Yap</button>
    </form>
    <p>Henüz üye değil misiniz? <a href="register.php">Üye Ol</a></p>
</div>

</body>
</html>
