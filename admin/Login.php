<?php
session_start();
$error = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php'; 
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT password FROM admin WHERE username = ?"; 
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            // Using direct comparison as requested for 'admin'/'admin'
            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                header("Location: index.php");
                exit(); 
            } else { $error = "Invalid credentials."; }
        } else { $error = "User not found."; }
        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Login | Sundaram Salon</title>
    <link rel="icon" type="image/png" href="Assets/icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #EBBB15;
            --dark: #0f0f0f;
            --charcoal: #1a1a1a;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            color: #fff;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            padding: 50px;
            border-radius: 30px;
            width: 100%;
            max-width: 400px;
            border: 1px solid rgba(235, 187, 21, 0.1);
            text-align: center;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .logo-area img { width: 80px; margin-bottom: 20px; filter: drop-shadow(0 0 10px rgba(235, 187, 21, 0.3)); }
        h1 { font-size: 24px; font-weight: 800; letter-spacing: 2px; margin-bottom: 5px; }
        h1 span { color: var(--gold); }
        p.subtitle { font-size: 10px; text-transform: uppercase; letter-spacing: 4px; color: #888; margin-bottom: 40px; }
        .input-box { position: relative; margin-bottom: 25px; text-align: left; }
        .input-box i { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--gold); }
        input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 15px 15px 15px 55px;
            border-radius: 15px;
            color: #fff;
            box-sizing: border-box;
            transition: 0.3s;
        }
        input:focus { outline: none; border-color: var(--gold); background: rgba(255,255,255,0.1); }
        .login-btn {
            width: 100%;
            padding: 16px;
            background: var(--gold);
            border: none;
            border-radius: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        .login-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(235, 187, 21, 0.3); }
        .error { color: #ff5f5f; font-size: 13px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-area">
            <img src="../Assets/logo.png" alt="Logo">
            <h1>SUNDARAM <span>SALON</span></h1>
            <p class="subtitle">Management Portal</p>
        </div>
        <form method="POST">
            <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="login-btn">Secure Login</button>
            <?php if($error) echo "<div class='error'>$error</div>"; ?>
        </form>
    </div>
</body>
</html>