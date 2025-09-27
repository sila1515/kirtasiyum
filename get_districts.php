<?php
require 'config.php';

$city_id = $_GET['city_id'] ?? 0;
$city_id = (int)$city_id;

if($city_id > 0){
    $stmt = $pdo->prepare("SELECT id, name FROM districts WHERE city_id = ? ORDER BY name ASC");
    $stmt->execute([$city_id]);
    $districts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($districts);
}else{
    echo json_encode([]);
}
