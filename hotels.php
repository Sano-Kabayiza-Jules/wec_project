<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Find Your Perfect Hotel</h1>
        <p class="lead mb-4">Discover the best hotels around the world with Neural Booking</p>
    </div>
</section>

<!-- Hotels Section -->
<section class="container mb-5">
    <div class="row">
        <!-- Filters -->
        <div class="col-md-3">
            <div class="filter-section mb-4">
                <h5>Filters</h5>
                <form action="hotels.php" method="GET">
                    <div class="mb-3">
                        <label class="form-label">Price Range</label>
                        <input type="range" class="form-range" min="50" max="500" step="50" id="priceRange" name="price">
                        <div class="d-flex justify-content-between">
                            <span>$50</span>
                            <span id="priceValue">$275</span>
                            <span>$500</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Star Rating</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="5" id="rating5" name="rating[]">
                            <label class="form-check-label" for="rating5">
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="4" id="rating4" name="rating[]">
                            <label class="form-check-label" for="rating4">
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star"></span>
                                4 stars
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="3" id="rating3" name="rating[]">
                            <label class="form-check-label" for="rating3">
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star text-warning"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                3 stars
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amenities</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="wifi" id="wifi" name="amenities[]">
                            <label class="form-check-label" for="wifi">Free WiFi</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="pool" id="pool" name="amenities[]">
                            <label class="form-check-label" for="pool">Swimming Pool</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="spa" id="spa" name="amenities[]">
                            <label class="form-check-label" for="spa">Spa</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="gym" id="gym" name="amenities[]">
                            <label class="form-check-label" for="gym">Gym</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                </form>
            </div>
        </div>

        <!-- Hotels List -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>125 Hotels Available</h4>
                <div>
                    <select class="form-select" onchange="location = this.value;">
                        <option value="hotels.php?sort=recommended">Sort by: Recommended</option>
                        <option value="hotels.php?sort=price_low">Sort by: Price Low to High</option>
                        <option value="hotels.php?sort=price_high">Sort by: Price High to Low</option>
                        <option value="hotels.php?sort=rating">Sort by: Rating</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <!-- Hotel listings would be dynamically generated from database -->
                <?php
                include 'config.php';
                
                // Build query based on filters
                $sql = "SELECT * FROM hotels WHERE 1=1";
                $params = [];
                
                if (isset($_GET['price']) && !empty($_GET['price'])) {
                    $sql .= " AND price_per_night <= ?";
                    $params[] = $_GET['price'];
                }
                
                if (isset($_GET['rating']) && !empty($_GET['rating'])) {
                    $placeholders = implode(',', array_fill(0, count($_GET['rating']), '?'));
                    $sql .= " AND rating IN ($placeholders)";
                    $params = array_merge($params, $_GET['rating']);
                }
                
                // Execute query
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($hotels as $hotel): ?>
                <div class="col-md-6 mb-4">
                    <div class="card hotel-card">
                        <img src="<?php echo $hotel['image_url'] ?: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'; ?>" class="card-img-top" alt="<?php echo $hotel['name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $hotel['name']; ?></h5>
                            <p class="text-muted"><?php echo $hotel['city'] . ', ' . $hotel['country']; ?></p>
                            <div class="mb-2">
                                <?php
                                $rating = $hotel['rating'];
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= floor($rating)) {
                                        echo '<span class="fa fa-star text-warning"></span>';
                                    } elseif ($i == ceil($rating) && !is_int($rating)) {
                                        echo '<span class="fa fa-star-half-alt text-warning"></span>';
                                    } else {
                                        echo '<span class="fa fa-star"></span>';
                                    }
                                }
                                ?>
                                <span class="ms-1"><?php echo $rating; ?> (<?php echo rand(50, 200); ?> reviews)</span>
                            </div>
                            <p class="card-text"><?php echo substr($hotel['description'], 0, 100) . '...'; ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="text-primary mb-0">$<?php echo $hotel['price_per_night']; ?> <small class="text-muted">/night</small></h5>
                                <a href="hotel-detail.php?id=<?php echo $hotel['id']; ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</section>

<script>
    // Price range slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    
    // Set initial value if coming from filter
    <?php if (isset($_GET['price'])): ?>
    priceRange.value = <?php echo $_GET['price']; ?>;
    priceValue.textContent = '$' + priceRange.value;
    <?php else: ?>
    priceRange.value = 275;
    <?php endif; ?>
    
    priceRange.addEventListener('input', function() {
        priceValue.textContent = '$' + this.value;
    });
</script>

<?php include 'footer.php'; ?>