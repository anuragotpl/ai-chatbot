<?php
session_start();
$conn = new mysqli("localhost","root","","chat_ai");

if($_POST){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if($user && password_verify($pass,$user['password'])){
        
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<!-- ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI';
    background: linear-gradient(270deg,#0f172a,#1e293b,#020617);
    background-size: 600% 600%;
    animation: bgMove 10s infinite alternate;
}

@keyframes bgMove {
    0% {background-position: left;}
    100% {background-position: right;}
}

.card {
    width: 320px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(15px);
    color: white;
    box-shadow: 0 0 30px rgba(0,0,0,0.6);
    animation: fadeIn 1s ease;
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(30px);}
    to {opacity:1; transform: translateY(0);}
}

h2 {
    text-align: center;
}

.input-box {
    position: relative;
    margin: 20px 0;
}

.input-box input {
     width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    outline: none;
    box-sizing: border-box;
}

.input-box label {
    position: absolute;
    left: 12px;
    top: 12px;
    color: gray;
    transition: 0.3s;
}

.input-box input:focus + label,
.input-box input:valid + label {
    top: -8px;
    left: 10px;
    font-size: 12px;
    color: #3b82f6;
}

.icon {
    position: absolute;
    right: 10px;
    top: 12px;
    color: gray;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    background: #3b82f6;
    color: white;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #2563eb;
    transform: scale(1.05);
}

.error {
    color: red;
    text-align: center;
}

a {
    color: #3b82f6;
    text-decoration: none;
}
</style>

</head>
<body>

<div class="card">
    <h2>🔐 Login</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">

        <div class="input-box">
            <input type="email" name="email" required>
            <label>Email</label>
            <i class="fa fa-envelope icon"></i>
        </div>

        <div class="input-box">
            <input type="password" name="password" required>
            <label>Password</label>
            <i class="fa fa-lock icon"></i>
        </div>

        <button>Login</button>
    </form>

    <p style="text-align:center;">
        No account? <a href="register.php">Register</a>
    </p>
</div>

</body>
</html>