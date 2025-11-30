<?php session_start(); include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delicious Restaurant</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="style.css">
  
</head>
<body>




<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#home">
         <img src="assets/logo.png" 
           width="40" height="40" class="me-2 rounded-circle" alt="Logo">
      Delicious
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link active" href="#home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#menu">Menu</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#our-chefs">Chefs</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#reviews">Reviews</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#contact">Contact</a>
        </li>

        <?php if(isset($_SESSION['username'])): ?>
          <li class="nav-item dropdown ms-lg-3">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?= htmlspecialchars($_SESSION['username']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item ms-lg-3">
            <a href="login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
            <a href="signup.php" class="btn btn-warning btn-sm text-dark fw-semibold">Sign Up</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>


<section id="home" class="banner d-flex align-items-center justify-content-center text-center">
  <div class="banner-overlay"></div>
  <div class="banner-content text-white">
    <h1>Welcome to Delicious Restaurant</h1>
    <p>Enjoy tasty food and great moments</p>
    <a href="#menu" class="btn btn-light mt-3">View Menu</a>
  </div>
</section>



<section id="about" class="container py-20">
  <h2 class="text-center mb-4">About Us</h2>
  <p class="text-center text-muted mb-4">We started in 2025 with a dream to serve happiness with every bite! We believe in freshness, flavor, and family.</p>
  <div class="row justify-content-center align-items-center about-row">
    <div class="col-md-6 mb-3">
      <img src="https://www.foodandwine.com/thmb/ZVHRZ0Kj3g14-zNjQ8tYI9W-yyQ=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/global-tastemakers-us-restaurants-tatiana-8c5c9ef8f16e4d199277e33cd6d1513c.jpg" class="img-fluid rounded about-img" alt="Restaurant">
    </div>
    <div class="col-md-6 mb-3">
      <img src="https://www.gazebo.ae/wp-content/uploads/2021/05/Gazebo-Page-Banner.webp" class="img-fluid rounded about-img" alt="Chef">
    </div>
  </div>
</section>


<!--Menu section-->

<section id="menu" class="container py-5">
  <h2 class="text-center mb-5">Our Special Menu</h2>
  <div class="row g-4">

    <div class="col-md-3 col-sm-6">
      <a href="burger.php" class="text-decoration-none text-dark">
        <div class="card text-center menu-card">
          <img src="assets/burgar.jpg" class="card-img-top" alt="Burger">
          <div class="card-body">
            <h5>Burger</h5>
            <p>$8.99</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-3 col-sm-6">
      <a href="pasta.php" class="text-decoration-none text-dark">
        <div class="card text-center menu-card">
          <img src="assets/pasta.jpg" class="card-img-top" alt="Pasta">
          <div class="card-body">
            <h5>Pasta</h5>
            <p>$7.49</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-3 col-sm-6">
      <a href="salad.php" class="text-decoration-none text-dark">
        <div class="card text-center menu-card">
          <img src="assets/salad.jpg" class="card-img-top" alt="Salad">
          <div class="card-body">
            <h5>Salad</h5>
            <p>$6.99</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-3 col-sm-6">
      <a href="icecream.php" class="text-decoration-none text-dark">
        <div class="card text-center menu-card">
          <img src="assets/ice.jpg" class="card-img-top" alt="Ice Cream">
          <div class="card-body">
            <h5>Ice Cream</h5>
            <p>$4.49</p>
          </div>
        </div>
      </a>
    </div>

    

  </div>
</section>


<!--Cheef section-->

<section id="our-chefs" class="chef-section">
  <div class="container py-5">
    <h2 class="text-center mb-5">Meet Our Amazing Chefs 👨‍🍳</h2>
    <div class="row text-center g-4">
      
      <div class="col-lg-4 col-md-6">
        <div class="p-3">
        <img src="assets/1.jpg" 
               alt="Chef Mario" class="rounded-circle mb-3 chef-img">
          <h4>Mario Rossi</h4>
          <p class="text-warning fw-bold">Head Chef</p>
          <p class="text-muted">Master of Italian and Mediterranean cuisine with over 15 years of experience.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="p-3">
             <img src="assets/3.jpg" 
               alt="Chef Anya" class="rounded-circle mb-3 chef-img">
          <h4>Anya Sharma</h4>
          <p class="text-warning fw-bold">Pastry Chef</p>
          <p class="text-muted">Specializes in delicate desserts and baked goods, making every meal complete.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-12">
        <div class="p-3">
           <img src="assets/2.jpg" 
               alt="Chef Kenji" class="rounded-circle mb-3 chef-img">
          <h4>Kenji Tanaka</h4>
          <p class="text-warning fw-bold">Sous Chef</p>
          <p class="text-muted">Brings modern techniques and a global fusion twist to our daily specials.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<!--reviews section-->

<section id="reviews" class="testimonials-section">
  <div class="container py-2">
    <h2 class="text-center mb-5">What Our Guests Say 🌟</h2>
    <div class="row g-4">

      <div class="col-md-4">
        <div class="card p-4 testimonial-card">
          <div class="d-flex align-items-center mb-3">
            <h4 class="text-warning me-2">★★★★★</h4>
            <h6 class="mb-0">"The Best in Town!"</h6>
          </div>
          <p class="fst-italic">"The atmosphere was cozy, and the food was outstanding! The staff were attentive and made our evening perfect. Highly recommend the pasta!"</p>
          <p class="fw-bold mb-0 mt-3 text-end">- Sarah J.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card p-4 testimonial-card">
          <div class="d-flex align-items-center mb-3">
            <h4 class="text-warning me-2">★★★★★</h4>
            <h6 class="mb-0">"Amazing Service and Quality"</h6>
          </div>
          <p class="fst-italic">"We celebrated a birthday here, and everything was flawless.
             The quality of the ingredients truly shines through. The burger was massive and delicious."</p>
          <p class="fw-bold mb-0 mt-3 text-end">- Michael D.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card p-4 testimonial-card">
          <div class="d-flex align-items-center mb-3">
            <h4 class="text-warning me-2">★★★★★</h4>
            <h6 class="mb-0">"A Must-Visit Restaurant"</h6>
          </div>
          <p class="fst-italic">"From appetizers to dessert, every dish was a delight. 
            The pastry chef's ice cream is incredible. We can't wait to come back for another meal.
            There sirvices is best, i love it"</p>
          <p class="fw-bold mb-0 mt-3 text-end">- Chen L.</p>
        </div>
      </div>

    </div>
  </div>
</section>
<!--reviews section end-->


<!--2nd About section-->
<section id="about" class="container py-5  adab" >
  <h2 class="text-center mb-4">Our Story & Philosophy</h2>
  <p class="text-center text-muted mb-5">We started in 2010 with a dream to serve happiness with every bite! We believe in freshness, flavor, and family.</p>
  
  <div class="row align-items-center">
    
    <div class="col-lg-6 mb-4 mb-lg-0">
      <h3 class="text-dark mb-3">The Delicious Journey 🍲</h3>
      <p>
        **Delicious Restaurant** began as a small family venture with a single goal: to share authentic, heartwarming meals with our community. Over the years, we've grown, but our commitment remains the same—to use **locally sourced ingredients** and time-honored recipes.
      </p>
      <p>
        Our founder, **Chef Elena**, envisioned a space where every guest feels like they're sitting down at home. This ethos drives our kitchen every day, ensuring that every dish we serve carries a touch of passion and tradition.
      </p>
      <img src="assets/bg.jpg" 
           class="img-fluid rounded shadow-lg mt-3 about-img" alt="Cozy restaurant interior view">
    </div>
    
    <div class="col-lg-6">
      <h3 class="text-dark mb-4">Our Core Values ✨</h3>
      
      <div class="d-flex align-items-start mb-4">
        <h1 class="text-warning me-3">✔️</h1>
        <div>
          <h5 class="fw-bold">Farm-to-Table Freshness</h5>
          <p class="text-muted mb-0">We partner directly with local farms to ensure our produce, meats, and dairy are the freshest available, often harvested just hours before preparation.</p>
        </div>
      </div>
      
      <div class="d-flex align-items-start mb-4">
        <h1 class="text-warning me-3">🤝</h1>
        <div>
          <h5 class="fw-bold">Community Focus</h5>
          <p class="text-muted mb-0">More than just a restaurant, we aim to be a welcoming gathering spot, supporting local initiatives and celebrating neighborhood events.</p>
        </div>
      </div>
      
      <div class="d-flex align-items-start">
        <h1 class="text-warning me-3">🔬</h1>
        <div>
          <h5 class="fw-bold">Culinary Innovation</h5>
          <p class="text-muted mb-0">While respecting tradition, our chefs constantly innovate, blending classic techniques with modern flavors to surprise and delight your palate.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!--2nd About End-->



<!-- Contact us-->

<section id="contact" class="container py-5 text-center">
  <h2>Contact Us</h2>
  <p class="text-muted">We’d love to hear from you! Fill out the form below and we’ll get back soon.</p>
  <form class="w-75 mx-auto mt-4">
    <input type="text" class="form-control mb-3" placeholder="Your Name">
    <input type="email" class="form-control mb-3" placeholder="Your Email">
    <textarea class="form-control mb-3" rows="4" placeholder="Your Message"></textarea>
    <button class="btn btn-dark w-100">Send Message</button>
  </form>
</section>

        <!---1st fotter 
<footer>
  <p>© 2025 Delicious Restaurant | All Rights Reserved</p>
</footer>

-->

<footer>
    <div class="container">
        <div class="row">
            
            <div class="col-md-4 mb-3">
                <div class="footer-heading">Delicious Restaurant</div>
                <p>Serving quality food and happy moments since 2025. Our passion is your plate.   <a href="admin_orders.php"><i class="fa-solid fa-key" style="color:gray"></i></a></p>
                <p>
                    <a href="#" class="me-3">Facebook</a> | 
                    <a href="#" class="me-3">Instagram</a> | 
                    <a href="#">Twitter</a>
                </p>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="footer-heading">Quick Links</div>
                <ul class="list-unstyled">
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#menu">Menu</a></li>
                    <li><a href="#reservation">Reservations</a></li>
                    <li><a href="#reviews">Testimonials</a></li>
                </ul>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="footer-heading">Visit Us</div>
                <p><i class="fas fa-map-marker-alt"></i> Uttara Ajimpur. Dhaka,1230</p>
                <p><i class="fas fa-phone"></i> +88 0171234-5678</p>
                <p><i class="fas fa-envelope"></i> info@delicious.com</p>
            </div>

        </div>

        <div class="copyright-bar">
            &copy; 2025 Delicious Restaurant | All Rights Reserved
        </div>
    </div>
 <!---2nd fotter end-->





<!--scroll button--->
<!-- Scroll to Top Button (HTML) -->
<button onclick="topFunction()" id="scrollTopBtn" title="Go to top">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16">
    <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5z"/>
  </svg>
</button>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



<script>
  // Get the button
  const mybutton = document.getElementById("scrollTopBtn");

  // When the user scrolls down 200px from the top of the document, show the button
  window.onscroll = function() {scrollFunction()};

  function scrollFunction() {
    if (document.body.scrollTop > 400 || document.documentElement.scrollTop > 400) {
      mybutton.style.display = "block";
    } else {
      mybutton.style.display = "none";
    }
  }

  // When the user clicks on the button, scroll to the top of the document smoothly
  function topFunction() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  }
</script>



</body>
</html>