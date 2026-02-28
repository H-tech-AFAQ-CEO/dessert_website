<?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-bg"></div>
        <div class="floating-element float-1">🍰</div>
        <div class="floating-element float-2">🍦</div>
        <div class="floating-element float-3">🍫</div>
        <div class="floating-element float-4">🧁</div>
        <div class="hero-content">
            <h1>Indulge in Sweet Perfection</h1>
            <p>Premium Desserts, Ice Cream & Chocolates Made with Love</p>
            <a href="#products" class="cta-button">Explore Our Menu</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <h2 class="section-title">Why Choose Us</h2>
        <p class="section-subtitle">We deliver sweetness with care, quality, and passion</p>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-cookie-bite"></i>
                <h3>Fresh Daily</h3>
                <p>All our desserts are made fresh every day with premium, natural ingredients</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-truck"></i>
                <h3>Fast Delivery</h3>
                <p>Quick and reliable delivery to your doorstep within 2 hours in the city</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-star"></i>
                <h3>Premium Quality</h3>
                <p>Only the finest ingredients sourced from trusted suppliers worldwide</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-gift"></i>
                <h3>Custom Orders</h3>
                <p>Special occasions deserve special treats. We customize for you</p>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories" id="categories">
        <h2 class="section-title">Browse Our Collections</h2>
        <p class="section-subtitle">Discover your favorite sweet treats from our extensive collections</p>
        <div class="categories-grid">
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Desserts Collection" class="category-image">
                <div class="category-overlay">
                    <h3 class="category-title">Desserts</h3>
                    <p class="category-count">24+ Varieties</p>
                </div>
            </div>
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1560008581-09826d1de69e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Ice Cream Collection" class="category-image">
                <div class="category-overlay">
                    <h3 class="category-title">Ice Cream</h3>
                    <p class="category-count">18+ Flavors</p>
                </div>
            </div>
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1511381939415-e44015466834?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Chocolates Collection" class="category-image">
                <div class="category-overlay">
                    <h3 class="category-title">Chocolates</h3>
                    <p class="category-count">30+ Options</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <h2 class="section-title">Featured Products</h2>
        <p class="section-subtitle">Our most loved treats that customers keep coming back for</p>
        <div class="products-grid">
            <!-- Product 1 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1571115764595-644a1f56a55c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Chocolate Cake">
                    <span class="product-badge">New</span>
                </div>
                <div class="product-info">
                    <div class="product-category">Desserts</div>
                    <h3 class="product-name">Chocolate Cake</h3>
                    <p class="product-description">Rich, moist chocolate layers with premium cocoa and chocolate ganache</p>
                    <div class="product-footer">
                        <span class="product-price">$12.99</span>
                        <button class="add-to-cart" data-id="1" data-name="Chocolate Cake" data-price="12.99">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <!-- Product 2 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Vanilla Dream Ice Cream">
                    <span class="product-badge">Popular</span>
                </div>
                <div class="product-info">
                    <div class="product-category">Ice Cream</div>
                    <h3 class="product-name">Vanilla Dream</h3>
                    <p class="product-description">Classic vanilla made with real Madagascar vanilla beans and cream</p>
                    <div class="product-footer">
                        <span class="product-price">$8.99</span>
                        <button class="add-to-cart" data-id="2" data-name="Vanilla Dream" data-price="8.99">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <!-- Product 3 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1511381939415-e44015466834?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Truffle Box">
                </div>
                <div class="product-info">
                    <div class="product-category">Chocolate</div>
                    <h3 class="product-name">Truffle Box</h3>
                    <p class="product-description">Assorted handmade truffles in an elegant gift box - perfect for gifting</p>
                    <div class="product-footer">
                        <span class="product-price">$24.99</span>
                        <button class="add-to-cart" data-id="3" data-name="Truffle Box" data-price="24.99">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1558961363-fa8fdf82db35?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Cookie Platter">
                </div>
                <div class="product-info">
                    <div class="product-category">Desserts</div>
                    <h3 class="product-name">Cookie Platter</h3>
                    <p class="product-description">Dozen freshly baked assorted cookies including chocolate chip, oatmeal, and macadamia</p>
                    <div class="product-footer">
                        <span class="product-price">$15.99</span>
                        <button class="add-to-cart" data-id="4" data-name="Cookie Platter" data-price="15.99">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <!-- Product 5 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Lemon Sorbet">
                    <span class="product-badge">New</span>
                </div>
                <div class="product-info">
                    <div class="product-category">Ice Cream</div>
                    <h3 class="product-name">Lemon Sorbet</h3>
                    <p class="product-description">Refreshing citrus sorbet made with organic lemons, completely dairy-free</p>
                    <div class="product-footer">
                        <span class="product-price">$7.99</span>
                        <button class="add-to-cart" data-id="5" data-name="Lemon Sorbet" data-price="7.99">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <!-- Product 6 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1533900298318-6b8da08a523e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Gift Hamper">
                </div>
                <div class="product-info">
                    <div class="product-category">Chocolate</div>
                    <h3 class="product-name">Gift Hamper</h3>
                    <p class="product-description">Premium chocolate selection with truffles, bars, and bonbons for special occasions</p>
                    <div class="product-footer">
                        <span class="product-price">$34.99</span>
                        <button class="add-to-cart" data-id="6" data-name="Gift Hamper" data-price="34.99">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <h2 class="section-title">What Our Customers Say</h2>
        <p class="section-subtitle">Don't just take our word for it - hear from our satisfied customers</p>
        <div class="testimonials-slider">
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">"The best chocolate cake I've ever had! Moist, rich, and not too sweet. Perfect for birthdays!"</p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah Johnson" class="author-avatar">
                    <div class="author-info">
                        <h4>Sarah Johnson</h4>
                        <p>Regular Customer</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <p class="testimonial-text">"Their ice cream is incredible! The vanilla dream tastes like real vanilla beans. So creamy!"</p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/men/54.jpg" alt="Michael Chen" class="author-avatar">
                    <div class="author-info">
                        <h4>Michael Chen</h4>
                        <p>Food Blogger</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">"I ordered the gift hamper for my wife's birthday. She loved it! The presentation was beautiful."</p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/women/67.jpg" alt="Emma Davis" class="author-avatar">
                    <div class="author-info">
                        <h4>Emma Davis</h4>
                        <p>Event Planner</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter" id="contact">
        <div class="newsletter-content">
            <h2>Join Our Sweet Community</h2>
            <p>Subscribe for exclusive offers, new product launches, and sweet surprises!</p>
            <form class="newsletter-form" id="subscribeForm">
                <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
                <button type="submit" class="newsletter-button">Subscribe</button>
            </form>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>