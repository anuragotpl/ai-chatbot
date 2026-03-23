<?php
$conn = new mysqli("localhost","root","","chat_ai");

if($_POST){
    $email = strtolower($_POST['email']);;
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 🔍 CHECK EMAIL EXISTS
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s",$email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $error = "❌ Email already registered!";
    } else {

        $stmt = $conn->prepare("INSERT INTO users (email,password) VALUES (?,?)");
        $stmt->bind_param("ss",$email,$pass);

        if($stmt->execute()){
            $success = "✅ Account created! Go to login.";
        } else {
            $error = "❌ Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
body {
    margin: 0;
    height: 100vh;
    font-family: Arial;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg,#020617,#0f172a);
}

.card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 15px;
    width: 300px;
    color: white;
    box-shadow: 0 0 20px rgba(0,0,0,0.5);

    display: flex;
    flex-direction: column;
}

input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: none;
    outline: none;
    box-sizing: border-box; /* 🔥 IMPORTANT */
}

button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border: none;
    background: #22c55e;
    color: white;
    border-radius: 10px;
    cursor: pointer;
    box-sizing: border-box; /* 🔥 MUST */
}

a {
    color: #3b82f6;
    text-decoration: none;
}

.success {
    color: lightgreen;
}
.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
</style>

</head>
<body>

<div class="card">
    <h2>📝 Register</h2>

    <?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input name="email" placeholder="Email" required>
        <input name="password" type="password" placeholder="Password" required>
        <button>Register</button>
    </form>

    <p>Already have account? <a href="login.php">Login</a></p>
</div>

</body>
</html>