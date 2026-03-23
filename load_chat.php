<?php
session_start();
$conn = new mysqli("localhost","root","","chat_ai");

$user_id = $_SESSION['user_id'];

$res = $conn->query("SELECT role,message FROM chats WHERE user_id=$user_id");

$data = [];

while($row=$res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);