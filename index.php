<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gourmet Haven | Fine Dining Experience</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-utensils text-primary me-2"></i>Gourmet Haven
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <a href="#reservation" class="btn btn-primary ms-lg-3">Book a Table</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section d-flex align-items-center">
        <div class="container text-center text-white">
            <h1 class="display-3 fw-bold mb-4 animate-up">Experience the Taste of Italy</h1>
            <p class="lead mb-5 animate-up delay-100">Authentic flavors, elegant ambiance, and unforgettable memories.</p>
            <div class="animate-up delay-200">
                <a href="#menu" class="btn btn-outline-light btn-lg me-3">View Menu</a>
                <a href="#reservation" class="btn btn-primary btn-lg">Book a Table</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://www.google.com/imgres?q=restaurant%20in%20usa&imgurl=https%3A%2F%2Fwww.masslive.com%2Fresizer%2FYQMSbj9TJKfrju5bTT0S_DHlWLw%3D%2Farc-anglerfish-arc2-prod-advancelocal%2Fpublic%2FCDDMME6YTFD4NF2CXCJDDNWHTI.jpg&imgrefurl=https%3A%2F%2Fwww.masslive.com%2Fnews%2F2024%2F07%2Fthis-is-the-nations-most-popular-fast-food-restaurant-usa-today-says.html&docid=M0wL6y7XwbTWxM&tbnid=BpYh1skHZd-KmM&vet=12ahUKEwj5xafXqs6SAxUBVUEAHaUFBIcQM3oECBQQAA..i&w=3304&h=2242&hcb=2&ved=2ahUKEwj5xafXqs6SAxUBVUEAHaUFBIcQM3oECBQQAA" alt="Our Chef" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-lg-6">
                    <h5 class="text-primary text-uppercase mb-3">About Us</h5>
                    <h2 class="display-5 fw-bold mb-4">We Create Delicious Memories</h2>
                    <p class="text-muted mb-4">Founded in 2010, Gourmet Haven has been serving authentic Italian cuisine with a modern twist. Our chefs use only the freshest ingredients to craft dishes that delight the senses.</p>
                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-certificate fa-2x text-primary me-3"></i>
                                <div>
                                    <h5 class="mb-0">Master Chefs</h5>
                                    <small class="text-muted">Award Winning Team</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-seedling fa-2x text-primary me-3"></i>
                                <div>
                                    <h5 class="mb-0">Fresh Ingredients</h5>
                                    <small class="text-muted">Direct from Farm</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="#about" class="btn btn-primary">Read More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase">Food Menu</h5>
                <h2 class="display-5 fw-bold">Our Delicious Menu</h2>
            </div>
            
            <ul class="nav nav-pills justify-content-center mb-5" id="menu-filters">
                <li class="nav-item">
                    <a class="nav-link active" data-filter="all" href="#">All</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-filter="starter" href="#">Starters</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-filter="main" href="#">Main Course</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-filter="dessert" href="#">Desserts</a>
                </li>
            </ul>

            <div class="row g-4" id="menu-container">
                <!-- Menu Item 1 -->
                <div class="col-lg-6 menu-item starter">
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 img-fluid rounded" src="images/menu-1.jpg" alt="" style="width: 80px;">
                        <div class="w-100 d-flex flex-column text-start ps-4">
                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                <span>Bruschetta</span>
                                <span class="text-primary">$12</span>
                            </h5>
                            <small class="fst-italic">Toasted bread with fresh tomatoes, basil, and garlic.</small>
                        </div>
                    </div>
                </div>
                <!-- Menu Item 2 -->
                <div class="col-lg-6 menu-item main">
                    <div class="d-flex align-items-center">
                        <img class="https://www.google.com/imgres?q=restaurant%20in%20usa&imgurl=https%3A%2F%2Fwww.masslive.com%2Fresizer%2FYQMSbj9TJKfrju5bTT0S_DHlWLw%3D%2Farc-anglerfish-arc2-prod-advancelocal%2Fpublic%2FCDDMME6YTFD4NF2CXCJDDNWHTI.jpg&imgrefurl=https%3A%2F%2Fwww.masslive.com%2Fnews%2F2024%2F07%2Fthis-is-the-nations-most-popular-fast-food-restaurant-usa-today-says.html&docid=M0wL6y7XwbTWxM&tbnid=BpYh1skHZd-KmM&vet=12ahUKEwj5xafXqs6SAxUBVUEAHaUFBIcQM3oECBQQAA..i&w=3304&h=2242&hcb=2&ved=2ahUKEwj5xafXqs6SAxUBVUEAHaUFBIcQM3oECBQQAA">
                        <div class="w-100 d-flex flex-column text-start ps-4">
                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                <span>Grilled Salmon</span>
                                <span class="text-primary">$25</span>
                            </h5>
                            <small class="fst-italic">Fresh salmon fillet with roasted vegetables and lemon sauce.</small>
                        </div>
                    </div>
                </div>
                <!-- Menu Item 3 -->
                <div class="col-lg-6 menu-item dessert">
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 img-fluid rounded" src="images/menu-3.jpg" alt="" style="width: 80px;">
                        <div class="w-100 d-flex flex-column text-start ps-4">
                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                <span>Tiramisu</span>
                                <span class="text-primary">$10</span>
                            </h5>
                            <small class="fst-italic">Classic Italian dessert with coffee-soaked ladyfingers.</small>
                        </div>
                    </div>
                </div>
                  <!-- Menu Item 4 -->
                 <div class="col-lg-6 menu-item starter">
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 img-fluid rounded" src="images/menu-4.jpg" alt="" style="width: 80px;">
                        <div class="w-100 d-flex flex-column text-start ps-4">
                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                <span>Caprese Salad</span>
                                <span class="text-primary">$14</span>
                            </h5>
                            <small class="fst-italic">Mozzarella, tomatoes, basil, and balsamic glaze.</small>
                        </div>
                    </div>
                </div>
                 <!-- Menu Item 5 -->
                 <div class="col-lg-6 menu-item main">
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 img-fluid rounded" src="images/menu-5.jpg" alt="" style="width: 80px;">
                        <div class="w-100 d-flex flex-column text-start ps-4">
                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                <span>Pasta Carbonara</span>
                                <span class="text-primary">$22</span>
                            </h5>
                            <small class="fst-italic">Spaghetti with pancetta, egg, and pecorino cheese.</small>
                        </div>
                    </div>
                </div>
                 <!-- Menu Item 6 -->
                 <div class="col-lg-6 menu-item dessert">
                    <div class="d-flex align-items-center">
                        <img class="flex-shrink-0 img-fluid rounded" src="images/menu-6.jpg" alt="" style="width: 80px;">
                        <div class="w-100 d-flex flex-column text-start ps-4">
                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                <span>Panna Cotta</span>
                                <span class="text-primary">$11</span>
                            </h5>
                            <small class="fst-italic">Creamy vanilla dessert with berry coulis.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reservation Section -->
    <section id="reservation" class="py-5 bg-dark text-white reservation-section">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="p-5">
                        <h5 class="text-primary text-uppercase">Reservation</h5>
                        <h1 class="display-4 fw-bold mb-4">Book A Table Online</h1>
                        <p class="lead">Enjoy an unforgettable dining experience. Reserve your table now for any occasion.</p>
                        <ul class="list-unstyled mt-4">
                            <li class="mb-3"><i class="fa fa-check text-primary me-3"></i>Best Price Guaranteed</li>
                            <li class="mb-3"><i class="fa fa-check text-primary me-3"></i>Fresh Ingredients</li>
                            <li class="mb-3"><i class="fa fa-check text-primary me-3"></i>Expert Chefs</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-primary p-5 rounded shadow">
                        <h3 class="text-white mb-4">Book Your Table</h3>
                        <form id="reservationForm" action="php/process_reservation.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                                        <label for="name">Your Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required>
                                        <label for="email">Your Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating date" id="date3" data-target-input="nearest">
                                        <input type="date" class="form-control" id="date" name="date" placeholder="Date" required />
                                        <label for="date">Date</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating time" id="time3" data-target-input="nearest">
                                        <input type="time" class="form-control" id="time" name="time" placeholder="Time" required />
                                        <label for="time">Time</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" id="select1" name="guests" required>
                                          <option value="1">1 Person</option>
                                          <option value="2">2 People</option>
                                          <option value="3">3 People</option>
                                          <option value="4">4 People</option>
                                          <option value="5">5 People</option>
                                          <option value="6">6 People</option>
                                          <option value="more">More than 6</option>
                                        </select>
                                        <label for="select1">No Of People</label>
                                      </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Your Phone" required>
                                        <label for="phone">Your Phone</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" placeholder="Special Request" id="message" name="message" style="height: 100px"></textarea>
                                        <label for="message">Special Request</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-dark w-100 py-3" type="submit">Book Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-5">
        <div class="container py-5">
             <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase">Gallery</h5>
                <h2 class="display-5 fw-bold">Our Photo Gallery</h2>
            </div>
            <div class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item position-relative overflow-hidden rounded">
                        <img class="img-fluid w-100" src="images/gallery-1.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item position-relative overflow-hidden rounded">
                        <img class="img-fluid w-100" src="images/gallery-2.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item position-relative overflow-hidden rounded">
                        <img class="img-fluid w-100" src="images/gallery-3.jpg" alt="">
                    </div>
                </div>
                 <div class="col-lg-4 col-md-6">
                    <div class="gallery-item position-relative overflow-hidden rounded">
                        <img class="img-fluid w-100" src="images/gallery-4.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item position-relative overflow-hidden rounded">
                        <img class="img-fluid w-100" src="images/gallery-5.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item position-relative overflow-hidden rounded">
                        <img class="img-fluid w-100" src="images/gallery-6.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase">Testimonials</h5>
                <h2 class="display-5 fw-bold">What Our Clients Say</h2>
            </div>
             <div class="row justify-content-center">
                 <div class="col-lg-8">
                    <div id="testimonialCarousel" class="carousel slide text-center" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="testimonial-item p-4">
                                     <i class="fa fa-quote-left fa-3x text-primary mb-4"></i>
                                    <p class="fs-4 mb-4">"The food was absolutely wonderful, from preparation to presentation, very pleasing. We especially enjoyed the special drinks and the personalized service."</p>
                                    <h5 class="mb-1">John Doe</h5>
                                    <span class="fst-italic text-muted">Food Critic</span>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="testimonial-item p-4">
                                     <i class="fa fa-quote-left fa-3x text-primary mb-4"></i>
                                    <p class="fs-4 mb-4">"Hands down the best Italian restaurant in town! The staff was friendly and attentive, and the atmosphere was perfect for a romantic dinner."</p>
                                    <h5 class="mb-1">Jane Smith</h5>
                                    <span class="fst-italic text-muted">Regular Customer</span>
                                </div>
                            </div>
                        </div>
                         <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-primary rounded-circle" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-primary rounded-circle" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                 </div>
             </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase">Contact Us</h5>
                <h2 class="display-5 fw-bold">Contact For Any Query</h2>
            </div>
            <div class="row g-4">
                <div class="col-12">
                     <iframe class="w-100 rounded" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.2884638779956!2d-73.98773123512876!3d40.71077676677945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a263b655555%3A0x6b6e4d4d6d6d6d6!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1625624778396!5m2!1sen!2sbd" 
                    height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5 footer">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-primary mb-4">Company</h4>
                    <a class="text-light d-block mb-2" href="#">About Us</a>
                    <a class="text-light d-block mb-2" href="#">Contact Us</a>
                    <a class="text-light d-block mb-2" href="#">Reservation</a>
                    <a class="text-light d-block mb-2" href="#">Privacy Policy</a>
                    <a class="text-light d-block mb-2" href="#">Terms & Condition</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-primary mb-4">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, New York, USA</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@example.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-0" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-primary mb-4">Opening</h4>
                    <h5 class="text-light fw-normal">Monday - Saturday</h5>
                    <p>09AM - 09PM</p>
                    <h5 class="text-light fw-normal">Sunday</h5>
                    <p>10AM - 08PM</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-primary mb-4">Newsletter</h4>
                    <p>Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-primary w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">Gourmet Haven</a>, All Right Reserved. 
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="">Home</a>
                            <a href="">Cookies</a>
                            <a href="">Help</a>
                            <a href="">FQAs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
