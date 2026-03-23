<?php
require_once "config/database.php";

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "user"){
    exit("error");
}

$user_id = $_SESSION["user"]["id"];
$innovation_id = intval($_POST["innovation_id"] ?? 0);

if($innovation_id <= 0){
    exit("error");
}


$stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id=? AND innovation_id=?");
$stmt->execute([$user_id, $innovation_id]);

if($stmt->fetch()){
    echo "already";
    exit();
}


$stmt = $pdo->prepare("INSERT INTO favorites(user_id, innovation_id) VALUES(?,?)");
$stmt->execute([$user_id, $innovation_id]);

echo "ok";