<?php
session_start();
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lumbini_fancy";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'checkout.php';
} else {
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'checkout.php';
}
$message = "";
if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch user
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['cart_id'] = $row['id'];
            $_SESSION['cart_name'] = $row['name'];
            $_SESSION['cart_email'] = $row['email'];

            header("Location: $redirect");
            exit();
        } else {
            $message = "❌ Invalid Password";
        }
    } else {
        $message = "❌ No user found with this email!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Login - Lumbini Fancy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(-45deg, #141e30, #243b55, #0f0f0f);
      background-size: 400% 400%;
      animation: gradientBG 10s ease infinite;
      font-family: 'Segoe UI', sans-serif;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-card {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 25px;
      width: 320px;
      color: #fff;
      border: 1px solid rgba(255,255,255,0.2);
    }

    .login-card h3 {
      text-align: center;
      margin-bottom: 15px;
      font-size: 1.3rem;
      color: #00d2ff;
    }

    .form-label {
      font-size: 0.85rem;
    }

    .form-control {
      background: rgba(255,255,255,0.1);
      border: none;
      color: #fff;
      height: 34px;
      font-size: 0.9rem;
    }

    .form-control:focus {
      background: rgba(255,255,255,0.15);
      box-shadow: 0 0 5px #00d2ff;
    }

    .btn-login {
      background: linear-gradient(45deg, #00d2ff, #3a7bd5);
      border: none;
      width: 100%;
      padding: 7px;
      font-size: 0.9rem;
      border-radius: 6px;
      color: white;
    }

    .btn-login:hover {
      box-shadow: 0 0 8px rgba(0,210,255,0.6);
      transform: scale(1.03);
    }

    .card-footer {
      text-align: center;
      font-size: 0.8rem;
      margin-top: 10px;
    }

    a {
      color: #00d2ff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .alert {
      font-size: 0.8rem;
      padding: 5px 10px;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3>User Login</h3>
    <?php if ($message): ?>
      <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>
<form method="POST" action="">
    <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

      <div class="mb-2">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" name="login" class="btn-login mt-2">Login</button>
    </form>
    <div class="card-footer">
      Don’t have an account? <a href="register.php">Register</a>
    </div>
  </div>

</body>
</html>
