<?php
require 'config.php';

$district_id = $_GET['district_id'] ?? 0;
$district_id = (int)$district_id;

if($district_id > 0){
    $stmt = $pdo->prepare("SELECT id, name FROM schools WHERE district_id = ? ORDER BY name ASC");
    $stmt->execute([$district_id]);
    $schools = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($schools);
}else{
    echo json_encode([]);
}
