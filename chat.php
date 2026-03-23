<?php
session_start();
$conn = new mysqli("localhost", "root", "", "chat_ai");

if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}

// ----------------------
// READ INPUT
// ----------------------
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if(!$data){
    echo "Invalid JSON";
    exit;
}

// ----------------------
// GET DATA
// ----------------------
$conversation = $data['conversation'] ?? [];
//$user_id = $data['user_id'] ?? 'guest';
$user_id = $_SESSION['user_id'];

// ----------------------
// SAVE TEMP JSON
// ----------------------
file_put_contents("temp.json", json_encode([
    "conversation" => $conversation,
    "user_id" => $user_id
], JSON_UNESCAPED_UNICODE));

// ----------------------
// SAVE LAST USER MESSAGE
// ----------------------
$lastMsg = end($conversation);

if($lastMsg && isset($lastMsg['role']) && $lastMsg['role'] == 'user'){

    $msg = $lastMsg['content'] ?? '';

    if($msg != ""){
        $stmt = $conn->prepare("INSERT INTO chats (role, message, user_id) VALUES ('user', ?, ?)");
        $stmt->bind_param("ss", $msg, $user_id);

        if(!$stmt->execute()){
            echo "USER INSERT ERROR: " . $stmt->error;
        }
    }
}

// ----------------------
// RUN PYTHON
// ----------------------
$output = shell_exec("python chat.py 2>&1");

// DEBUG
// if(!$output){
//     $output = "Python returned empty response";
// }
if(!$output){
    echo json_encode([
        "type" => "error",
        "message" => "Python returned empty response"
    ]);
    exit;
}

$aiData = json_decode($output, true);

// Agar JSON nahi mila (fallback)
if(!$aiData){
    $aiData = [
        "type" => "text",
        "message" => trim($output)
    ];
}

$saveText = "";

if($aiData["type"] == "image"){
    $saveText = $aiData["file"]; // image filename
} else {
    $saveText = $aiData["message"] ?? "";
}


// ----------------------
// SAVE AI RESPONSE
// ----------------------
$stmt = $conn->prepare("INSERT INTO chats (role, message, user_id) VALUES ('ai', ?, ?)");
$stmt->bind_param("ss", $saveText, $user_id);

if(!$stmt->execute()){
    echo json_encode([
        "type" => "error",
        "message" => "AI INSERT ERROR: " . $stmt->error
    ]);
    exit;
}
// ----------------------
// RETURN RESPONSE
// ----------------------
echo json_encode($aiData);

?>