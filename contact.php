<?php
$success = $error = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST["name"];
    $email   = $_POST["email"];
    $message = $_POST["message"];

    $conn = new mysqli("localhost", "root", "", "lumbini_fancy");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) $success = "Message sent successfully!";
    else $error = "Failed to send message.";

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Lumbini Fancy Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    body { background-color: #f8f9fa; }
    .contact-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
    .info-section {
    margin-top: 20px;
}

.info-box {
    display: flex;
    align-items: center;
    background-color: #f1fdf4;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 12px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.info-box:hover {
    background-color: #e6f7ee;
    transform: scale(1.02);
}

.info-box i {
    font-size: 20px;
    color: #28a745;
    margin-right: 12px;
    min-width: 24px;
    text-align: center;
}

.info-box span {
    font-size: 16px;
    color: #333;
    font-weight: 500;
}

    .map iframe, .store-image { width: 100%; border-radius: 10px; }
    .social a { font-size: 20px; margin-right: 10px; color: #28a745; }
    
    </style>
</head>
<body>

<div class="container my-5">
  <h2 class="text-center mb-4">Contact Us</h2>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php elseif ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <div class="row contact-container">
    <!-- Left: Info -->
    <div class="col-md-5">
      <h4>Lumbini Online Fancy Store</h4>
      <div class="info-section">
        <h5 class="mb-3 mt-4">📌 Store Contact Information</h5>

  <div class="info-box">
    <i class="fas fa-map-marker-alt"></i>
    <span>Kohalpur Dasbigha 11, Nepal</span>
  </div>
  <div class="info-box">
    <i class="fas fa-phone-alt"></i>
    <span>+977-9848174305</span>
  </div>
  <div class="info-box">
    <i class="fas fa-envelope"></i>
    <span>info@lumbinifancy.com</span>
  </div>
  <div class="info-box">
    <i class="fas fa-clock"></i>
    <span>Sun–Sat: 6AM–9PM</span>
  </div>
</div>

      <div class="social mt-3">
        <a href="https://facebook.com/lumbinifancystore" target="_blank"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href=""><i class="fab fa-whatsapp"></i></a>
      </div>
      <img src="images\board.jpg" alt="Storefront" class="store-image mt-4">
    </div>

    <!-- Right: Form -->
    <div class="col-md-7">
      <form method="post" action="contact.php">
        <div class="mb-3">
          <label>Your Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Your Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Your Message</label>
          <textarea name="message" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-success w-100">Send Message</button>
      </form>
    </div>
  </div>

  <!-- Map -->
  <div class="map mt-5">
    <h5 class="mb-3">Our Location</h5>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3516.2432255181407!2d81.6785257!3d28.199922!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3998654677aa8435%3A0x282576d0525064ac!2sLumbini%20fancy%20store!5e0!3m2!1sen!2snp!4v1738500356606!5m2!1sen!2snp" height="400" allowfullscreen="" loading="lazy"></iframe>
  </div>
</div>

</body>
</html>
