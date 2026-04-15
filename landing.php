<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$base = BASE_PATH;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>DriveRent – Premium Car Rental</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/landing/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:ital,wght@0,200..900;1,200..900&family=Public+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" media="screen">
    <link href="assets/css/slicknav.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link href="assets/css/all.min.css" rel="stylesheet" media="screen">
    <link href="assets/css/animate.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/mousecursor.css">
    <link href="assets/css/custom.css" rel="stylesheet" media="screen">
    <script>window.BASE = '<?= BASE_PATH ?>';</script>
    <style>
        .navbar-nav .nav-link{color:#fff!important}
        .hero-gold{background-image:url('assets/images/landing/hero-bg-image-gold.jpg')}
        .parallaxie{background-attachment:fixed;background-size:cover;background-repeat:no-repeat;background-position:center}
        .btn-get-started{background:linear-gradient(135deg,#c8a658,#e8c86a);color:#0a0a0a;font-weight:700;border-radius:6px;padding:14px 36px;text-decoration:none;display:inline-block;transition:all .3s}
        .btn-get-started:hover{background:linear-gradient(135deg,#b89648,#d8b85a);transform:translateY(-2px);box-shadow:0 8px 25px rgba(200,166,88,.35)}
        .btn-outline-light-custom{border:2px solid rgba(255,255,255,.4);color:#fff;border-radius:6px;padding:12px 32px;text-decoration:none;display:inline-block;transition:all .3s}
        .btn-outline-light-custom:hover{border-color:#c8a658;color:#c8a658}
        .stat-card{text-align:center;padding:30px 20px}
        .stat-card h3{font-size:2.5rem;font-weight:800;color:#c8a658;margin-bottom:4px}
        .stat-card p{color:rgba(255,255,255,.7);font-size:.9rem;margin:0}
        .fleet-card{background:#111;border-radius:12px;overflow:hidden;transition:transform .3s,box-shadow .3s}
        .fleet-card:hover{transform:translateY(-6px);box-shadow:0 12px 40px rgba(0,0,0,.5)}
        .fleet-card img{width:100%;height:220px;object-fit:cover}
        .fleet-card-body{padding:20px}
        .fleet-card-body h3{color:#fff;font-size:1.1rem;margin-bottom:4px}
        .fleet-card-body .price{color:#c8a658;font-size:1.4rem;font-weight:700}
        .fleet-card-body .price sub{font-size:.75rem;color:rgba(255,255,255,.5);font-weight:400}
        .fleet-card-body .meta{color:rgba(255,255,255,.5);font-size:.8rem;margin-top:8px}
        .section-dark{background:#0a0a0a;color:#fff}
        .section-bg{background:#111;color:#fff}
        .section-light{background:#f7f5f0;color:#111}
        .section-title-center h2{font-size:2.2rem;font-weight:800;color:#fff;margin-bottom:12px}
        .section-light .section-title-center h2{color:#111}
        .section-title-center span{color:#c8a658;font-size:.85rem;font-weight:600;text-transform:uppercase;letter-spacing:2px}
        .section-title-center p{color:rgba(255,255,255,.6);max-width:600px;margin:0 auto}
        .section-light .section-title-center p{color:rgba(0,0,0,.6)}
        .service-card{background:#1a1a1a;border-radius:12px;padding:30px;transition:transform .3s}
        .service-card:hover{transform:translateY(-4px)}
        .service-card .icon{width:50px;height:50px;margin-bottom:16px}
        .service-card h3{color:#fff;font-size:1.1rem;margin-bottom:8px}
        .service-card p{color:rgba(255,255,255,.55);font-size:.88rem;line-height:1.6}
        .step-card{text-align:center;padding:30px 20px}
        .step-card .step-num{width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#c8a658,#e8c86a);color:#0a0a0a;font-weight:800;font-size:1.2rem;display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px}
        .step-card h3{color:#fff;font-size:1.05rem;margin-bottom:8px}
        .step-card p{color:rgba(255,255,255,.55);font-size:.88rem}
        .pricing-card{background:#1a1a1a;border-radius:12px;padding:30px;transition:transform .3s;border:1px solid rgba(255,255,255,.08)}
        .pricing-card.featured{border-color:#c8a658;box-shadow:0 0 30px rgba(200,166,88,.15)}
        .pricing-card:hover{transform:translateY(-4px)}
        .pricing-card h3{color:#c8a658;font-size:.9rem;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px}
        .pricing-card .price{font-size:2.4rem;font-weight:800;color:#fff;margin-bottom:4px}
        .pricing-card .price sub{font-size:.8rem;color:rgba(255,255,255,.4);font-weight:400}
        .pricing-card ul{list-style:none;padding:0;margin:20px 0}
        .pricing-card ul li{color:rgba(255,255,255,.65);padding:6px 0;font-size:.88rem;border-bottom:1px solid rgba(255,255,255,.06)}
        .pricing-card ul li i{color:#c8a658;margin-right:8px}
        .testimonial-card{background:#1a1a1a;border-radius:12px;padding:28px}
        .testimonial-card .stars{color:#c8a658;margin-bottom:12px}
        .testimonial-card p{color:rgba(255,255,255,.65);font-size:.9rem;line-height:1.7;margin-bottom:16px}
        .testimonial-card .author{display:flex;align-items:center;gap:12px}
        .testimonial-card .author img{width:44px;height:44px;border-radius:50%;object-fit:cover}
        .testimonial-card .author h4{color:#fff;font-size:.9rem;margin:0}
        .testimonial-card .author span{color:rgba(255,255,255,.45);font-size:.78rem}
        footer a{color:#c8a658;text-decoration:none}
        footer a:hover{color:#e8c86a}
        .nav-login{color:#c8a658!important;border:1px solid #c8a658;border-radius:6px;padding:8px 20px!important;transition:all .3s}
        .nav-login:hover{background:#c8a658!important;color:#0a0a0a!important}
    </style>
</head>
<body>

<!-- Header -->
<header class="main-header" style="position:fixed;width:100%;z-index:1000;top:0">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg" style="background:rgba(10,10,10,.95);backdrop-filter:blur(10px)">
            <div class="container">
                <a class="navbar-brand" href="index.php" style="color:#c8a658;font-weight:800;font-size:1.4rem;text-decoration:none">
                    <img src="assets/images/landing/logo.svg" alt="DriveRent" style="height:36px">
                </a>
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                            <li class="nav-item"><a class="nav-link" href="#fleet">Fleet</a></li>
                            <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                            <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                        </ul>
                    </div>
                    <div class="header-btn" style="display:flex;gap:12px;align-items:center">
                        <a href="<?= $base ?>/login.php" class="nav-login">Sign In</a>
                        <a href="<?= $base ?>/register.php" class="btn-get-started" style="padding:8px 20px;font-size:.85rem">Get Started</a>
                    </div>
                </div>
                <div class="navbar-toggle"></div>
            </div>
        </nav>
    </div>
</header>

<!-- Hero Section -->
<section id="hero" class="section-dark" style="padding:140px 0 80px;background-image:url('assets/images/landing/hero-bg-image-gold.jpg');background-size:cover;background-position:center;position:relative">
    <div style="position:absolute;inset:0;background:rgba(10,10,10,.82)"></div>
    <div class="container" style="position:relative;z-index:2">
        <div class="row align-items-center">
            <div class="col-xl-7">
                <div style="max-width:640px">
                    <span style="color:#c8a658;font-size:.85rem;font-weight:600;text-transform:uppercase;letter-spacing:2px;display:block;margin-bottom:16px">Experience the Road in Style</span>
                    <h1 style="font-size:3rem;font-weight:900;color:#fff;line-height:1.15;margin-bottom:20px">Flexible Car Rental Service Designed For You</h1>
                    <p style="color:rgba(255,255,255,.65);font-size:1.05rem;line-height:1.7;margin-bottom:32px">We are a trusted car rental company dedicated to providing reliable, comfortable, and affordable transportation solutions. Our wide fleet of well-maintained vehicles includes economy cars, luxury sedans, and SUVs.</p>
                    <div style="display:flex;gap:16px;flex-wrap:wrap">
                        <a href="<?= $base ?>/register.php" class="btn-get-started">Book a Car Now</a>
                        <a href="#fleet" class="btn-outline-light-custom">View Our Fleet</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <!-- <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:40px">
                    <div class="stat-card" style="background:rgba(255,255,255,.06);border-radius:12px">
                        <h3>20k+</h3><p>Happy Customers</p>
                    </div>
                    <div class="stat-card" style="background:rgba(255,255,255,.06);border-radius:12px">
                        <h3>850+</h3><p>Cars In Fleet</p>
                    </div>
                    <div class="stat-card" style="background:rgba(255,255,255,.06);border-radius:12px">
                        <h3>75+</h3><p>Cities Covered</p>
                    </div>
                    <div class="stat-card" style="background:rgba(255,255,255,.06);border-radius:12px">
                        <h3>98%</h3><p>Satisfaction Rate</p>
                    </div>
                </div> -->
            </div>
        </div>

        <!-- How it works mini -->
        <div class="row" style="margin-top:60px">
            <div class="col-xl-4 col-md-4">
                <div style="display:flex;align-items:flex-start;gap:16px;padding:20px 0;border-top:1px solid rgba(255,255,255,.1)">
                    <div style="width:44px;height:44px;border-radius:8px;background:rgba(200,166,88,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <span style="color:#c8a658;font-weight:800;font-size:1rem">01</span>
                    </div>
                    <div>
                        <h3 style="color:#fff;font-size:1rem;margin-bottom:4px">Choose a Car</h3>
                        <p style="color:rgba(255,255,255,.5);font-size:.85rem;margin:0">Browse our diverse fleet and select the perfect vehicle for your journey.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-4">
                <div style="display:flex;align-items:flex-start;gap:16px;padding:20px 0;border-top:1px solid rgba(255,255,255,.1)">
                    <div style="width:44px;height:44px;border-radius:8px;background:rgba(200,166,88,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <span style="color:#c8a658;font-weight:800;font-size:1rem">02</span>
                    </div>
                    <div>
                        <h3 style="color:#fff;font-size:1rem;margin-bottom:4px">Book & Confirm</h3>
                        <p style="color:rgba(255,255,255,.5);font-size:.85rem;margin:0">Easy online booking with instant confirmation and flexible dates.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-4">
                <div style="display:flex;align-items:flex-start;gap:16px;padding:20px 0;border-top:1px solid rgba(255,255,255,.1)">
                    <div style="width:44px;height:44px;border-radius:8px;background:rgba(200,166,88,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <span style="color:#c8a658;font-weight:800;font-size:1rem">03</span>
                    </div>
                    <div>
                        <h3 style="color:#fff;font-size:1rem;margin-bottom:4px">Enjoy Driving</h3>
                        <p style="color:rgba(255,255,255,.5);font-size:.85rem;margin:0">Hit the road with comfort, performance, and complete confidence.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section-dark" style="padding:80px 0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div style="border-radius:12px;overflow:hidden">
                        <img src="assets/images/landing/about-us-image-1-gold.jpg" alt="About" style="width:100%;height:200px;object-fit:cover">
                    </div>
                    <div style="border-radius:12px;overflow:hidden;margin-top:40px">
                        <img src="assets/images/landing/about-us-image-2-gold.jpg" alt="About" style="width:100%;height:200px;object-fit:cover">
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <span style="color:#c8a658;font-size:.85rem;font-weight:600;text-transform:uppercase;letter-spacing:2px">About Us</span>
                <h2 style="font-size:2.2rem;font-weight:800;color:#fff;margin:12px 0 16px">Experience comfort with our rental expertise</h2>
                <p style="color:rgba(255,255,255,.6);line-height:1.7;margin-bottom:24px">We are a trusted car rental company dedicated to providing reliable, comfortable, and affordable transportation solutions. Our mission is to deliver high-quality car rental services that make every journey comfortable and stress-free.</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
                    <div style="background:rgba(255,255,255,.06);border-radius:10px;padding:20px;text-align:center">
                        <h3 style="color:#c8a658;font-size:1.8rem;font-weight:800;margin:0">20k+</h3>
                        <p style="color:rgba(255,255,255,.5);font-size:.82rem;margin:4px 0 0">Happy Customers</p>
                    </div>
                    <div style="background:rgba(255,255,255,.06);border-radius:10px;padding:20px;text-align:center">
                        <h3 style="color:#c8a658;font-size:1.8rem;font-weight:800;margin:0">850+</h3>
                        <p style="color:rgba(255,255,255,.5);font-size:.82rem;margin:4px 0 0">Cars In Our Fleet</p>
                    </div>
                </div>
                <a href="<?= $base ?>/register.php" class="btn-get-started">Join Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Fleet Section -->
<section id="fleet" class="section-bg" style="padding:80px 0">
    <div class="container">
        <div class="section-title-center" style="text-align:center;margin-bottom:48px">
            <span>Our Fleets</span>
            <h2>Our diverse fleet for comfort and performance</h2>
            <p>Choose from our wide range of well-maintained vehicles for every occasion</p>
        </div>
        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="fleet-card">
                    <img src="assets/images/cars/fleets-image-1.jpg" alt="Porsche 911">
                    <div class="fleet-card-body">
                        <h3>Porsche 911</h3>
                        <div class="price">$200 <sub>/Per Day</sub></div>
                        <div class="meta"><i class="fa-solid fa-user-group"></i> 2 Passengers &nbsp; <i class="fa-solid fa-gas-pump"></i> Petrol</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="fleet-card">
                    <img src="assets/images/cars/fleets-image-2.jpg" alt="Rolls Royce Phantom">
                    <div class="fleet-card-body">
                        <h3>Rolls Royce Phantom</h3>
                        <div class="price">$350 <sub>/Per Day</sub></div>
                        <div class="meta"><i class="fa-solid fa-user-group"></i> 5 Passengers &nbsp; <i class="fa-solid fa-gas-pump"></i> Diesel</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="fleet-card">
                    <img src="assets/images/cars/fleets-image-3.jpg" alt="BMW X6">
                    <div class="fleet-card-body">
                        <h3>BMW X6</h3>
                        <div class="price">$400 <sub>/Per Day</sub></div>
                        <div class="meta"><i class="fa-solid fa-user-group"></i> 7 Passengers &nbsp; <i class="fa-solid fa-gas-pump"></i> Petrol</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="fleet-card">
                    <img src="assets/images/cars/fleets-image-4.jpg" alt="Mercedes S-Class">
                    <div class="fleet-card-body">
                        <h3>Mercedes S-Class</h3>
                        <div class="price">$380 <sub>/Per Day</sub></div>
                        <div class="meta"><i class="fa-solid fa-user-group"></i> 5 Passengers &nbsp; <i class="fa-solid fa-gas-pump"></i> Diesel</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="fleet-card">
                    <img src="assets/images/cars/fleets-image-5.jpg" alt="Ferrari Daytona">
                    <div class="fleet-card-body">
                        <h3>Ferrari Daytona</h3>
                        <div class="price">$450 <sub>/Per Day</sub></div>
                        <div class="meta"><i class="fa-solid fa-user-group"></i> 2 Passengers &nbsp; <i class="fa-solid fa-gas-pump"></i> Petrol</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="fleet-card">
                    <img src="assets/images/cars/fleets-image-6.jpg" alt="Audi Q8">
                    <div class="fleet-card-body">
                        <h3>Audi Q8</h3>
                        <div class="price">$280 <sub>/Per Day</sub></div>
                        <div class="meta"><i class="fa-solid fa-user-group"></i> 5 Passengers &nbsp; <i class="fa-solid fa-gas-pump"></i> Diesel</div>
                    </div>
                </div>
            </div>
        </div>
        <div style="text-align:center;margin-top:16px">
            <a href="<?= $base ?>/register.php" class="btn-get-started">View Full Fleet & Book</a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="section-dark" style="padding:80px 0">
    <div class="container">
        <div class="section-title-center" style="text-align:center;margin-bottom:48px">
            <span>Our Services</span>
            <h2>Affordable and luxury car rental services</h2>
        </div>
        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="service-card">
                    <div class="icon"><img src="assets/images/landing/icon-service-1.svg" alt="" style="width:100%"></div>
                    <h3>Economy Car Rental</h3>
                    <p>Affordable and fuel-efficient vehicles perfect for daily commuting and city travel.</p>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="service-card">
                    <div class="icon"><img src="assets/images/landing/icon-service-2.svg" alt="" style="width:100%"></div>
                    <h3>Luxury Car Rental</h3>
                    <p>Premium vehicles for those who want to travel in style and ultimate comfort.</p>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="service-card">
                    <div class="icon"><img src="assets/images/landing/icon-service-3.svg" alt="" style="width:100%"></div>
                    <h3>Self-Drive Rental</h3>
                    <p>Enjoy the freedom of the open road with our self-drive car rental options.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-bg" style="padding:80px 0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <span style="color:#c8a658;font-size:.85rem;font-weight:600;text-transform:uppercase;letter-spacing:2px">Why Choose Us</span>
                <h2 style="font-size:2.2rem;font-weight:800;color:#fff;margin:12px 0 16px">Why customers trust our rental services</h2>
                <p style="color:rgba(255,255,255,.6);line-height:1.7;margin-bottom:24px">We stand out by delivering reliable, affordable, and customer-focused car rental services designed to make every journey smooth and stress-free.</p>
                <div style="margin-bottom:20px">
                    <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:16px">
                        <div style="width:40px;height:40px;border-radius:8px;background:rgba(200,166,88,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="fa-solid fa-car" style="color:#c8a658"></i>
                        </div>
                        <div>
                            <h4 style="color:#fff;font-size:.95rem;margin:0 0 4px">Wide Range Of Vehicles</h4>
                            <p style="color:rgba(255,255,255,.5);font-size:.85rem;margin:0">From economy cars to luxury models, choose the perfect ride for every journey.</p>
                        </div>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:16px">
                        <div style="width:40px;height:40px;border-radius:8px;background:rgba(200,166,88,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="fa-solid fa-bolt" style="color:#c8a658"></i>
                        </div>
                        <div>
                            <h4 style="color:#fff;font-size:.95rem;margin:0 0 4px">Easy & Fast Booking</h4>
                            <p style="color:rgba(255,255,255,.5);font-size:.85rem;margin:0">Quick online booking process with instant confirmation and flexible dates.</p>
                        </div>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:14px">
                        <div style="width:40px;height:40px;border-radius:8px;background:rgba(200,166,88,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="fa-solid fa-headset" style="color:#c8a658"></i>
                        </div>
                        <div>
                            <h4 style="color:#fff;font-size:.95rem;margin:0 0 4px">24/7 Customer Support</h4>
                            <p style="color:rgba(255,255,255,.5);font-size:.85rem;margin:0">Our dedicated team is always available to assist you on the road.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div style="border-radius:12px;overflow:hidden">
                        <img src="assets/images/landing/why-choose-image-1-gold.jpg" alt="" style="width:100%;height:260px;object-fit:cover">
                    </div>
                    <div style="border-radius:12px;overflow:hidden;margin-top:40px">
                        <img src="assets/images/landing/why-choose-image-2-gold.jpg" alt="" style="width:100%;height:260px;object-fit:cover">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-dark" style="padding:80px 0">
    <div class="container">
        <div class="section-title-center" style="text-align:center;margin-bottom:48px">
            <span>Testimonials</span>
            <h2>What our customers say</h2>
        </div>
        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"Outstanding service from start to finish. The car was immaculate, pickup was seamless, and the team was incredibly professional. Will definitely rent again."</p>
                    <div class="author">
                        <img src="assets/images/landing/testimonial-image-1.jpg" alt="">
                        <div><h4>Floyd Miles</h4><span>Business Traveler</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"Best car rental experience I've had. The booking process was simple, the vehicle was spotless, and the price was very fair. Highly recommend!"</p>
                    <div class="author">
                        <img src="assets/images/landing/testimonial-image-2.jpg" alt="">
                        <div><h4>Sarah Johnson</h4><span>Regular Customer</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"I've used many rental services before, but this one stands out. Great selection of cars, transparent pricing, and excellent customer support."</p>
                    <div class="author">
                        <img src="assets/images/landing/testimonial-image-3.jpg" alt="">
                        <div><h4>David Chen</h4><span>Corporate Client</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="section-bg" style="padding:80px 0">
    <div class="container">
        <div class="section-title-center" style="text-align:center;margin-bottom:48px">
            <span>Our Pricing Plan</span>
            <h2>Affordable car rental plans for every budget</h2>
        </div>
        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="pricing-card">
                    <h3>Economy</h3>
                    <div class="price">$39 <sub>/Per Day</sub></div>
                    <p style="color:rgba(255,255,255,.45);font-size:.82rem;margin:0 0 16px">Perfect for city drives and short trips</p>
                    <ul>
                        <li><i class="fa-solid fa-check"></i> Compact & Sedan categories</li>
                        <li><i class="fa-solid fa-check"></i> Basic insurance included</li>
                        <li><i class="fa-solid fa-check"></i> Free cancellation</li>
                        <li><i class="fa-solid fa-check"></i> 24/7 roadside assistance</li>
                    </ul>
                    <a href="<?= $base ?>/register.php" class="btn-get-started" style="width:100%;text-align:center;display:block">Get Started</a>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="pricing-card featured">
                    <h3>Premium</h3>
                    <div class="price">$79 <sub>/Per Day</sub></div>
                    <p style="color:rgba(255,255,255,.45);font-size:.82rem;margin:0 0 16px">Best value for comfort & style</p>
                    <ul>
                        <li><i class="fa-solid fa-check"></i> SUV & Crossover categories</li>
                        <li><i class="fa-solid fa-check"></i> Comprehensive insurance</li>
                        <li><i class="fa-solid fa-check"></i> Free pickup & drop-off</li>
                        <li><i class="fa-solid fa-check"></i> Priority support</li>
                    </ul>
                    <a href="<?= $base ?>/register.php" class="btn-get-started" style="width:100%;text-align:center;display:block">Get Started</a>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="pricing-card">
                    <h3>Luxury</h3>
                    <div class="price">$149 <sub>/Per Day</sub></div>
                    <p style="color:rgba(255,255,255,.45);font-size:.82rem;margin:0 0 16px">The ultimate driving experience</p>
                    <ul>
                        <li><i class="fa-solid fa-check"></i> Luxury & Sports categories</li>
                        <li><i class="fa-solid fa-check"></i> Full insurance coverage</li>
                        <li><i class="fa-solid fa-check"></i> Chauffeur available</li>
                        <li><i class="fa-solid fa-check"></i> VIP concierge service</li>
                    </ul>
                    <a href="<?= $base ?>/register.php" class="btn-get-started" style="width:100%;text-align:center;display:block">Get Started</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-dark" style="padding:80px 0;background-image:url('assets/images/landing/cta-bg-image.jpg');background-size:cover;background-position:center;position:relative">
    <div style="position:absolute;inset:0;background:rgba(10,10,10,.85)"></div>
    <div class="container" style="position:relative;z-index:2;text-align:center">
        <h2 style="font-size:2.4rem;font-weight:800;color:#fff;margin-bottom:16px">Ready to Hit the Road?</h2>
        <p style="color:rgba(255,255,255,.6);font-size:1.05rem;max-width:560px;margin:0 auto 32px">Create your free account today and get access to our full fleet with exclusive member pricing and priority booking.</p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
            <a href="<?= $base ?>/register.php" class="btn-get-started">Create Free Account</a>
            <a href="<?= $base ?>/login.php" class="btn-outline-light-custom">Sign In</a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer id="contact" class="section-bg" style="padding:60px 0 30px;border-top:1px solid rgba(255,255,255,.08)">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div style="margin-bottom:20px">
                    <img src="assets/images/landing/logo.svg" alt="DriveRent" style="height:32px">
                </div>
                <p style="color:rgba(255,255,255,.5);font-size:.88rem;line-height:1.7">From daily city drives to weekend getaways, our fleet reflects our commitment to comfort, safety, and excellent service.</p>
                <div style="display:flex;gap:12px;margin-top:16px">
                    <a href="#" style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);text-decoration:none;transition:all .3s"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);text-decoration:none;transition:all .3s"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);text-decoration:none;transition:all .3s"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);text-decoration:none;transition:all .3s"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <h3 style="color:#fff;font-size:1rem;margin-bottom:16px">Quick Links</h3>
                <ul style="list-style:none;padding:0">
                    <li style="margin-bottom:8px"><a href="#hero" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Home</a></li>
                    <li style="margin-bottom:8px"><a href="#about" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">About Us</a></li>
                    <li style="margin-bottom:8px"><a href="#fleet" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Our Fleet</a></li>
                    <li style="margin-bottom:8px"><a href="#services" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Services</a></li>
                    <li style="margin-bottom:8px"><a href="#pricing" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Pricing</a></li>
                </ul>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <h3 style="color:#fff;font-size:1rem;margin-bottom:16px">Our Services</h3>
                <ul style="list-style:none;padding:0">
                    <li style="margin-bottom:8px"><a href="#services" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Economy Car Rental</a></li>
                    <li style="margin-bottom:8px"><a href="#services" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Luxury Car Rental</a></li>
                    <li style="margin-bottom:8px"><a href="#services" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Self-Drive Rental</a></li>
                    <li style="margin-bottom:8px"><a href="#services" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Airport Pickup & Drop</a></li>
                    <li style="margin-bottom:8px"><a href="#services" style="color:rgba(255,255,255,.5);font-size:.88rem;text-decoration:none">Chauffeur Service</a></li>
                </ul>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <h3 style="color:#fff;font-size:1rem;margin-bottom:16px">Contact Us</h3>
                <ul style="list-style:none;padding:0">
                    <li style="color:rgba(255,255,255,.5);font-size:.88rem;margin-bottom:10px"><i class="fa-solid fa-phone" style="color:#c8a658;margin-right:8px"></i> +00 123 456 789</li>
                    <li style="color:rgba(255,255,255,.5);font-size:.88rem;margin-bottom:10px"><i class="fa-solid fa-envelope" style="color:#c8a658;margin-right:8px"></i> info@driverent.com</li>
                    <li style="color:rgba(255,255,255,.5);font-size:.88rem"><i class="fa-solid fa-location-dot" style="color:#c8a658;margin-right:8px"></i> 123 Drive Street, Suite 5B</li>
                </ul>
            </div>
        </div>
        <div style="border-top:1px solid rgba(255,255,255,.08);padding-top:20px;margin-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap">
            <p style="color:rgba(255,255,255,.35);font-size:.82rem;margin:0">&copy; 2026 DriveRent. All rights reserved.</p>
            <div style="display:flex;gap:20px">
                <a href="#" style="color:rgba(255,255,255,.35);font-size:.82rem;text-decoration:none">Privacy Policy</a>
                <a href="#" style="color:rgba(255,255,255,.35);font-size:.82rem;text-decoration:none">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/jquery-3.7.1.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/wow.min.js"></script>
<script>
new WOW().init();
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});
</script>
</body>
</html>
