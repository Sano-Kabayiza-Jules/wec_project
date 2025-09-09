<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Find Your Perfect Apartment</h1>
        <p class="lead mb-4">Discover the best apartments around the world with Neural Booking</p>
    </div>
</section>

<!-- Apartments Section -->
<section class="container mb-5">
    <div class="row">
        <!-- Filters -->
        <div class="col-md-3">
            <div class="filter-section mb-4">
                <h5>Filters</h5>
                <form action="apartments.php" method="GET">
                    <div class="mb-3">
                        <label class="form-label">Price Range</label>
                        <input type="range" class="form-range" min="30" max="300" step="30" id="priceRange" name="price">
                        <div class="d-flex justify-content-between">
                            <span>$30</span>
                            <span id="priceValue">$165</span>
                            <span>$300</span>
                        </div>
                    </div>
                    <div class="mb-3">