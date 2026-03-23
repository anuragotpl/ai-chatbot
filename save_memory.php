<?php
session_start();
$conn = new mysqli("localhost","root","","chat_ai");

$user_id = $_SESSION['user_id'];

$key = $_POST['key'];
$value = $_POST['value'];

$stmt = $conn->prepare("REPLACE INTO memory (user_id, `key`, value) VALUES (?,?,?)");
$stmt->bind_param("iss",$user_id,$key,$value);
$stmt->execute();