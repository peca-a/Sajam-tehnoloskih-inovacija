<?php
require_once "config/database.php";

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "user"){
    exit();
}

$user_id = $_SESSION["user"]["id"];
$innovation_id = intval($_POST["innovation_id"] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM votes WHERE user_id=? AND innovation_id=?");
$stmt->execute([$user_id,$innovation_id]);

if($stmt->fetch()){
    echo "already";
    exit();
}

$stmt = $pdo->prepare("INSERT INTO votes(user_id,innovation_id) VALUES(?,?)");
$stmt->execute([$user_id,$innovation_id]);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM votes WHERE innovation_id=?");
$stmt->execute([$innovation_id]);

echo $stmt->fetchColumn();