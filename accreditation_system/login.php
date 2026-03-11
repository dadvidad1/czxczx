<?php
session_start();
include __DIR__ . '/config.php';

$error = '';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && hash('sha256', $password) === $user['password']) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];

            header("Location: index.php");
            exit;
        }
        $error = "Invalid email or password.";
    } else {
        $error = "Please enter both email and password.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Accreditation System</title>
<link rel="stylesheet" href="css/styles.css">
<style>
body {
  display:flex;justify-content:center;align-items:center;height:100vh;margin:0;background:#f5f6f8;
}
.login-box {
  background:#fff;padding:30px;border-radius:12px;width:100%;max-width:400px;
  box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
h2 {text-align:center;color:#2563eb;margin-bottom:20px;}
.error {color:red;text-align:center;margin-bottom:10px;}
button {width:100%;padding:10px;border:none;border-radius:8px;background:#2563eb;color:#fff;font-weight:600;}
button:hover {background:#1e40af;}
</style>
</head>
<body>
<div class="login-box">
  <h2>Accreditation Management System</h2>
  <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <label>Email</label>
    <input type="email" name="email" required style="width:100%;padding:10px;margin-bottom:12px;border:1px solid #ccc;border-radius:6px;">
    <label>Password</label>
    <input type="password" name="password" required style="width:100%;padding:10px;margin-bottom:12px;border:1px solid #ccc;border-radius:6px;">
    <button type="submit">Login</button>
  </form>
</div>
</body>
</html>
