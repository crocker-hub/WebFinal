<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['email'] = $email;
        header("Location: index.php");
        exit();
    } else {
        $error = "❌ Pogrešan email ili lozinka!";
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Gym Login | Protein Shop</title>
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
        .login-container {
            background: #1c1c1c;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.7);
            width: 350px;
            text-align: center;
        }
        .login-container h2 {
            margin-bottom: 20px;
            color: #f1c40f;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .login-container input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }
        .login-container input[type="text"],
        .login-container input[type="password"] {
            background: #333;
            color: #fff;
        }
        .login-container button {
            width: 100%;
            padding: 12px;
            background: #f1c40f;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .login-container button:hover {
            background: #d4ac0d;
        }
        .error {
            color: #e74c3c;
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
    <div class="login-container">
        <h2>Gym Login</h2>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="post">
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Šifra" required>
            <button type="submit">Prijava</button>
        </form>
        <div class="footer">
            Nemaš račun? <a href="register.php">Registriraj se</a>
        </div>
    </div>
</body>
</html>