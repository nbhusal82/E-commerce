<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$message = "";
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header("Location: index.php");
        exit;
    } else {
        $message = "❌ Invalid email or password!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - Lumbini Fancy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
/* Animated gradient background */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(-45deg, #4e73df, #1cc88a, #f6c23e, #e74a3b);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* Card style */
.login-card {
    background: rgba(255,255,255,0.95);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    max-width: 350px;
    width: 100%;
}

/* Card header */
.card-header {
    font-size: 1.5rem;
    font-weight: 600;
    background: #4e73df;
    color: white;
    text-align: center;
    border-radius: 10px 10px 0 0;
    margin-bottom: 15px;
}

/* Inputs */
input.form-control {
    padding: 10px;
    font-size: 0.95rem;
}

/* Button */
.btn-primary {
    background: #4e73df;
    border: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn-primary:hover {
    background: #2e59d9;
}

/* Alert */
.alert-danger {
    font-size: 0.85rem;
    text-align: center;
}

/* Footer */
.card-footer {
    text-align: center;
    font-size: 0.8rem;
    color: #555;
    margin-top: 10px;
}
</style>
</head>
<body>

<div class="login-card">
    <div class="card-header">Admin Login</div>
    <?php if ($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>
    <div class="card-footer">Only one admin account allowed</div>
</div>

</body>
</html>
