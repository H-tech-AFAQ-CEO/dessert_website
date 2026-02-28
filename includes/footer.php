    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Sweet Delights</h3>
                <p>Crafting delicious memories since 2020. Premium desserts, ice cream, and chocolates made with love and the finest ingredients.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#features">Why Choose Us</a></li>
                    <li><a href="pages/shop.php">Shop</a></li>
                    <li><a href="pages/gallery.php">Gallery</a></li>
                    <li><a href="index.php#testimonials">Reviews</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">Returns & Exchanges</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Track Order</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                    <li><i class="fas fa-envelope"></i> hello@sweetdelights.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Sweet Street, Dessert Valley, CA 90210</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Sweet Delights. All rights reserved. | Designed and developed by Afaq Ahmad</p>
        </div>
    </footer>
    
        <!-- Chatbot -->
        <div class="chat-button">
            <i class="fas fa-comments"></i>
        </div>
        <div class="chat-window">
            <div class="chat-header">
                <h3>Sweet Delights Chat</h3>
                <button class="close-btn">&times;</button>
            </div>
            <div class="chat-messages">
                <!-- Messages will be added here -->
            </div>
            <div class="typing-indicator">
                <span></span><span></span><span></span>
            </div>
            <div class="chat-input">
                <input type="text" placeholder="Ask me about our products, orders, delivery...">
                <button>Send</button>
            </div>
        </div>
    
        <script>
        // Mobile Menu Toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });

        // Cart Functionality
        const cartIcon = document.querySelector('.cart-icon');
        const cartSidebar = document.querySelector('.cart-sidebar');
        const closeCart = document.querySelector('.close-cart');
        const cartItemsContainer = document.querySelector('.cart-items');
        const cartTotal = document.querySelector('.total-price');
        const cartBadge = document.querySelector('.badge');
        const checkoutButton = document.querySelector('.checkout-button');

        // Cart Toggle
        cartIcon.addEventListener('click', () => {
            cartSidebar.classList.add('active');
            loadCart();
        });

        closeCart.addEventListener('click', () => {
            cartSidebar.classList.remove('active');
        });

        // Add to Cart Functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();

                const productId = button.getAttribute('data-id');
                const productName = button.getAttribute('data-name');
                const productPrice = parseFloat(button.getAttribute('data-price'));

                // Send AJAX request to add item
                fetch('add_item.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `product_id=${encodeURIComponent(productId)}&product_name=${encodeURIComponent(productName)}&product_price=${encodeURIComponent(productPrice)}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateCartBadge(data.total_items);
                        updateCartDisplay(data.cart, data.total_price);

                        // Visual feedback
                        button.innerHTML = '<i class="fas fa-check"></i> Added!';
                        button.style.background = 'linear-gradient(135deg, #06d6a0, #06c)';

                        setTimeout(() => {
                            button.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Cart';
                            button.style.background = 'linear-gradient(135deg, var(--primary-color), #ff8fa3)';
                        }, 1500);

                        // Show cart sidebar
                        cartSidebar.classList.add('active');
                    } else {
                        alert('Error adding item to cart: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error adding item to cart');
                });
            });
        });

        // Load cart from server
        function loadCart() {
            fetch('get_cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartBadge(data.total_items);
                    updateCartDisplay(data.cart, data.total_price);
                }
            })
            .catch(error => {
                console.error('Error loading cart:', error);
            });
        }

        // Update Cart Badge
        function updateCartBadge(count) {
            cartBadge.textContent = count;
        }

        // Update Cart Display
        function updateCartDisplay(cart, totalPrice) {
            cartItemsContainer.innerHTML = '';

            if (cart.length === 0) {
                cartItemsContainer.innerHTML = '<p style="text-align: center; color: #999; padding: 2rem;">Your cart is empty</p>';
                cartTotal.textContent = '$0.00';
                return;
            }

            cart.forEach(item => {
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <img src="https://images.unsplash.com/photo-1571115764595-644a1f56a55c?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="${item.name}" class="cart-item-image">
                    <div class="cart-item-details">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">$${parseFloat(item.price).toFixed(2)} × ${item.quantity}</div>
                    </div>
                    <div class="cart-item-remove" data-id="${item.id}">
                        <i class="fas fa-trash"></i>
                    </div>
                `;
                cartItemsContainer.appendChild(cartItem);
            });

            cartTotal.textContent = `$${totalPrice}`;

            // Add event listeners to remove buttons
            document.querySelectorAll('.cart-item-remove').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = this.getAttribute('data-id');
                    removeFromCart(itemId);
                });
            });
        }

        // Remove from Cart
        function removeFromCart(itemId) {
            fetch('remove_item.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${encodeURIComponent(itemId)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartBadge(data.total_items);
                    updateCartDisplay(data.cart, data.total_price);
                } else {
                    alert('Error removing item: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error removing item from cart');
            });
        }

        // Checkout Button
        checkoutButton.addEventListener('click', () => {
            fetch('get_cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.cart.length === 0) {
                        alert('Your cart is empty! Add some sweet treats first.');
                        return;
                    }

                    // Redirect to checkout page
                    window.location.href = 'pages/checkout.php';
                }
            });
        });

        // Newsletter Form
        const newsletterForm = document.getElementById('subscribeForm');
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = newsletterForm.querySelector('.newsletter-input').value;
            const button = newsletterForm.querySelector('.newsletter-button');
            
            button.textContent = 'Subscribed!';
            button.style.background = '#06d6a0';
            
            setTimeout(() => {
                button.textContent = 'Subscribe';
                button.style.background = 'white';
                newsletterForm.querySelector('.newsletter-input').value = '';
                
                // Show thank you message
                alert(`Thank you for subscribing with ${email}! You'll receive our sweet newsletter soon.`);
            }, 2000);
        });

        // Scroll Header Effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.boxShadow = '0 10px 40px rgba(0,0,0,0.15)';
                header.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                header.style.boxShadow = '0 5px 30px rgba(0,0,0,0.08)';
                header.style.background = 'rgba(255, 255, 255, 0.98)';
            }
        });

        // Smooth Scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Product Image Hover Effect Enhancement
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.zIndex = '10';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.zIndex = '1';
            });
        });

        // Initialize cart on page load
        loadCart();
    </script>
    
        <!-- Chatbot Script -->
        <script src="assets/js/chatbot.js"></script>
    </body>
</html>