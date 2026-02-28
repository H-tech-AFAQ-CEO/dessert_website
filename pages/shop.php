<?php
include '../includes/header.php';
include '../config/db.php';

// Fetch products grouped by category
$categories = ['Desserts', 'Ice Cream', 'Chocolate'];
$productsByCategory = [];

foreach ($categories as $category) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->execute([$category]);
    $productsByCategory[$category] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

    <!-- Shop Hero Section -->
    <section class="hero" id="shop-hero">
        <div class="hero-bg"></div>
        <div class="floating-element float-1">🍰</div>
        <div class="floating-element float-2">🍦</div>
        <div class="floating-element float-3">🍫</div>
        <div class="floating-element float-4">🧁</div>
        <div class="hero-content">
            <h1>Our Sweet Collection</h1>
            <p>Explore our complete range of premium desserts, ice cream, and chocolates</p>
        </div>
    </section>

    <?php foreach ($categories as $category): ?>
    <!-- <?php echo $category; ?> Section -->
    <section class="products" id="<?php echo strtolower(str_replace(' ', '-', $category)); ?>">
        <h2 class="section-title"><?php echo $category; ?></h2>
        <p class="section-subtitle">Discover our finest <?php echo strtolower($category); ?> collection</p>
        <div class="products-grid">
            <?php foreach ($productsByCategory[$category] as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>">
                </div>
                <div class="product-info">
                    <div class="product-category"><?php echo $product['category']; ?></div>
                    <h3 class="product-name"><?php echo $product['name']; ?></h3>
                    <p class="product-description"><?php echo $product['description']; ?></p>
                    <div class="product-footer">
                        <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                        <button class="add-to-cart" data-id="<?php echo $product['id']; ?>" data-name="<?php echo $product['name']; ?>" data-price="<?php echo $product['price']; ?>">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>

<?php include '../includes/footer.php'; ?>