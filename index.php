<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Find Your Perfect Stay</h1>
        <p class="lead mb-4">Discover the best hotels and apartments around the world with Neural Booking</p>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="search.php" method="GET">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Destination</label>
                                    <input type="text" class="form-control" name="destination" placeholder="City, region, or hotel" required>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Check-in</label>
                                    <input type="date" class="form-control" name="checkin" required>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Check-out</label>
                                    <input type="date" class="form-control" name="checkout" required>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Guests</label>
                                    <select class="form-select" name="guests">
                                        <option value="1">1 Adult</option>
                                        <option value="2" selected>2 Adults</option>
                                        <option value="3">3 Adults</option>
                                        <option value="4">4 Adults</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3 d-flex align-items-end">
                                    <button class="btn btn-primary w-100">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Hotels -->
<section class="container mb-5">
    <h2 class="text-center mb-4">Featured Hotels</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card room-card">
                <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Larana Hotel">
                <div class="card-body">
                    <h5 class="card-title">Larana Hotel</h5>
                    <p class="text-muted">New York, USA</p>
                    <div class="mb-2">
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star-half-alt text-warning"></span>
                        <span class="ms-1">4.5</span>
                    </div>
                    <p class="card-text">Luxury accommodations with premium amenities and exceptional service.</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-primary mb-0">$199 <small class="text-muted">/night</small></h5>
                        <a href="hotel-detail.php?id=1" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card room-card">
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Grand Plaza">
                <div class="card-body">
                    <h5 class="card-title">Grand Plaza</h5>
                    <p class="text-muted">Paris, France</p>
                    <div class="mb-2">
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="ms-1">4.0</span>
                    </div>
                    <p class="card-text">Elegant rooms with stunning city views and first-class service.</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-primary mb-0">$179 <small class="text-muted">/night</small></h5>
                        <a href="hotel-detail.php?id=2" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card room-card">
                <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Oceanview Resort">
                <div class="card-body">
                    <h5 class="card-title">Oceanview Resort</h5>
                    <p class="text-muted">Bali, Indonesia</p>
                    <div class="mb-2">
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="fa fa-star checked text-warning"></span>
                        <span class="ms-1">5.0</span>
                    </div>
                    <p class="card-text">Beachfront property with private access and tropical amenities.</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-primary mb-0">$299 <small class="text-muted">/night</small></h5>
                        <a href="hotel-detail.php?id=3" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="hotels.php" class="btn btn-outline-primary">View All Hotels</a>
    </div>
</section>

<!-- How it Works -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5">How Neural Booking Works</h2>
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h4>1. Search</h4>
                <p>Find your ideal hotel or apartment by location, date, and preferences.</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h4>2. Book</h4>
                <p>Select your room and complete the secure booking process.</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-icon">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <h4>3. Enjoy</h4>
                <p>Receive confirmation and enjoy your stay with peace of mind.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="container my-5">
    <h2 class="text-center mb-4">What Our Guests Say</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                    </div>
                    <p class="card-text">"Neural Booking made my vacation planning so easy. The booking process was smooth, and I got a great deal on a luxury hotel!"</p>
                    <div class="mt-auto">
                        <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="User" class="rounded-circle mb-2" width="60">
                        <h5 class="card-title mb-1">Sarah Johnson</h5>
                        <p class="text-muted">Business Traveler</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                    </div>
                    <p class="card-text">"I love the instant confirmation and the detailed information provided. The customer service through the chat was exceptional!"</p>
                    <div class="mt-auto">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="rounded-circle mb-2" width="60">
                        <h5 class="card-title mb-1">Michael Chen</h5>
                        <p class="text-muted">Frequent Traveler</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star text-warning"></span>
                        <span class="fa fa-star-half-alt text-warning"></span>
                    </div>
                    <p class="card-text">"The apartment options on Neural Booking are fantastic. I found the perfect place for my extended stay in Berlin."</p>
                    <div class="mt-auto">
                        <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="User" class="rounded-circle mb-2" width="60">
                        <h5 class="card-title mb-1">Emma Rodriguez</h5>
                        <p class="text-muted">Digital Nomad</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>