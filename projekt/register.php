<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);

    if ($stmt->execute()) {
        $success = "✅ Registracija uspješna! Možete se <a href='login.php'>prijaviti</a>.";
    } else {
        $error = "❌ Greška: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Registracija | Gym Protein Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #111, #222);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-container {
            background: #1c1c1c;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.7);
            width: 350px;
            text-align: center;
        }
        .register-container h2 {
            margin-bottom: 20px;
            color: #f1c40f;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .register-container input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }
        .register-container input[type="text"],
        .register-container input[type="password"] {
            background: #333;
            color: #fff;
        }
        .register-container button {
            width: 100%;
            padding: 12px;
            background: #f1c40f;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .register-container button:hover {
            background: #d4ac0d;
        }
        .error {
            color: #e74c3c;
            margin-bottom: 15px;
        }
        .success {
            color: #2ecc71;
            margin-bottom: 15px;
        }
        .footer {
            margin-top: 15px;
            font-size: 14px;
            color: #aaa;
        }
        .footer a {
            color: #f1c40f;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Registracija</h2>
        <?php 
            if (!empty($error)) echo "<div class='error'>$error</div>"; 
            if (!empty($success)) echo "<div class='success'>$success</div>"; 
        ?>
        <form method="post">
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Šifra" required>
            <button type="submit">Registriraj se</button>
        </form>
        <div class="footer">
            Već imaš račun? <a href="login.php">Prijavi se</a>
        </div>
    </div>
</body>
</html>
