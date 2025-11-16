<?php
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

// Register form submission
$message = "";
if (isset($_POST['register'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Name validation
    if (empty($name)) {
        $message = "Name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $message = "Name can only contain letters and spaces.";
    } elseif (strlen($name) < 3) {
        $message = "Name must be at least 3 characters long.";
    } elseif (strlen($name) > 50) {
        $message = "Name cannot be longer than 50 characters.";
    }
    // Email validation
    elseif (empty($email)) {
        $message = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        // Check if email already exists
        $email_check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $email_check->bind_param("s", $email);
        $email_check->execute();
        $email_check->store_result();
        if ($email_check->num_rows > 0) {
            $message = "Email is already registered.";
        }
        $email_check->close();
    }
    // Password validation
    if (!$message) { // Only check password if no previous errors
        if (strlen($password) < 5) {
            $message = "Password must be at least 5 characters long.";
        } elseif (!preg_match("/[A-Z]/", $password)) {
            $message = "Password must contain at least one uppercase letter.";
        } elseif (!preg_match("/[a-z]/", $password)) {
            $message = "Password must contain at least one lowercase letter.";
        } elseif (!preg_match("/[0-9]/", $password)) {
            $message = "Password must contain at least one number.";
        } elseif (!preg_match("/[!@#$%^&*]/", $password)) {
            $message = "Password must contain at least one special character (!@#$%^&*).";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert into database
            $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $name, $email, $hashed_password);

            if ($stmt->execute()) {
                $message = "✅ Registration successful!";
            } else {
                $message = "❌ Error: " . $conn->error;
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Register - Lumbini Fancy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            margin: 0;
            background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #000000);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f1f1f1;
            max-width: 320px;
            padding: 12px;
            border-radius: 12px;
        }

        .card-header {
            padding: 6px;
            background: rgba(0, 123, 255, 0.3);
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .card-header h3 {
            font-size: 1.1rem;
            margin: 0;
        }

        .card-body {
            padding: 10px;
        }

        .form-control {
            background-color: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            height: 32px;
            font-size: 0.85rem;
            padding: 4px 8px;
        }

        .form-control:focus {
            background-color: rgba(255,255,255,0.15);
            border-color: #00c6ff;
            box-shadow: 0 0 4px #00c6ff;
            color: #fff;
        }

        .btn-success {
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            border: none;
            padding: 6px;
            font-size: 0.85rem;
        }

        .btn-success:hover {
            transform: scale(1.04);
            box-shadow: 0 0 8px rgba(0,198,255,0.6);
        }

        .alert {
            font-size: 0.8rem;
            padding: 4px 8px;
            margin-bottom: 8px;
        }

        .card-footer {
            font-size: 0.75rem;
            padding: 6px;
        }

        a {
            color: #00c6ff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
            color: #66d9ff;
        }
    </style>
</head>
<body>

<div class="card shadow-lg border-0">
    <div class="card-header text-white text-center">
        <h3>User Registration</h3>
    </div>
    <div class="card-body">

        <!-- Display message -->
        <?php if(!empty($message)): ?>
            <div class="alert <?php echo strpos($message, '✅') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-2">
                <label class="form-label small">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-2">
                <label class="form-label small">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-2">
                <label class="form-label small">Password</label>
                <input type="password" name="password" class="form-control" required>
                <div class="form-text text-light" style="font-size: 0.7rem;">
                    5+ chars, include upper, lower, number & special.
                </div>
            </div>

            <button type="submit" name="register" class="btn btn-success w-100 mt-2">Register</button>
        </form>
    </div>
    <div class="card-footer text-center text-light">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>
