<!DOCTYPE html>
<html>
<head>
    <title>About Us - Lumbini Fancy Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/hero-bg.jpg') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        /* Card hover effect */
        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        /* Founder Section */
        .founder-img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
        }

        /* CTA button hover */
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004080;
        }
    </style>
</head>
<body>

<!-- Hero Section -->
<div class="hero">
    <h1>Lumbini Fancy Store</h1>
    <p class="lead">Your one-stop shop for quality fashion & lifestyle products!</p>
</div>

<!-- Our Story -->
<div class="container my-5">
    <h2 class="mb-4">Our Story</h2>
    <p>Lumbini Fancy Store started with a mission to provide high-quality, trendy products at affordable prices. Our goal is to make online shopping easy, enjoyable, and reliable for everyone. We carefully select each product to ensure quality, style, and value for our customers.</p>
</div>

<!-- Vision & Values -->
<div class="container my-5">
    <h2 class="mb-4 text-center">Our Values</h2>
    <div class="row text-center">
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-3 value-card">
                <img src="images/quality.jpg" class="card-img-top mx-auto" style="width:50px;">
                <div class="card-body">
                    <h5 class="card-title">Quality Products</h5>
                    <p class="card-text">We ensure that every product meets high-quality standards.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-3 value-card">
                <img src="images/affo.png" class="card-img-top mx-auto" style="width:50px;">
                <div class="card-body">
                    <h5 class="card-title">Affordable Prices</h5>
                    <p class="card-text">Trendy products that won’t hurt your budget.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-3 value-card">
                <img src="images/fast.png" class="card-img-top mx-auto" style="width:50px;">
                <div class="card-body">
                    <h5 class="card-title">Fast Delivery</h5>
                    <p class="card-text">Quick and reliable delivery for all orders.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-3 value-card">
                <img src="images/suuport.jpeg" class="card-img-top mx-auto" style="width:50px;">
                <div class="card-body">
                    <h5 class="card-title">Customer Support</h5>
                    <p class="card-text">Friendly support to help you with every query.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Founder / Team Section -->
<div class="container my-5">
    <h2 class="mb-4 text-center">Meet the Owner</h2>
    <div class="row justify-content-center text-center">
        <div class="col-md-4">
            <img src="images/owner.jpg" alt="Founder" class="founder-img mb-3">
            <h5>Thaneswor Bhusal</h5>
            <p>Owner & CEO of Lumbini Fancy Store, passionate about delivering quality products and excellent customer service.</p>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="text-center my-5 py-5 bg-light">
    <h3>Join Our Community!</h3>
    <p>Follow us on social media and stay updated with our latest products and offers.</p>
    <a href="contact.php" class="btn btn-primary btn-lg">Contact Us</a>
</div>

</body>
</html>
