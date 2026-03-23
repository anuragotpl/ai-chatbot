<?php
session_start();
$conn = new mysqli("localhost","root","","chat_ai");

$user_id = $_SESSION['user_id'];

$res = $conn->query("SELECT `key`,value FROM memory WHERE user_id=$user_id");

$data = [];

while($row=$res->fetch_assoc()){
    $data[$row['key']] = $row['value'];
}

echo json_encode($data);