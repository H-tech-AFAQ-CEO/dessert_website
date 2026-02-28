<?php
session_start();
require_once '../config/config.php';

$message = isset($_SESSION['success']) ? $_SESSION['success'] : 'Order placed successfully!';
unset($_SESSION['success']);
?>

<?php include '../includes/header.php'; ?>

<section class="success">
    <div class="container">
        <div class="success-content">
            <i class="fas fa-check-circle"></i>
            <h1>Order Successful!</h1>
            <p><?php echo htmlspecialchars($message); ?></p>
            <p>You will receive a confirmation email shortly with your order details.</p>
            <a href="../index.php" class="btn-primary">Continue Shopping</a>
        </div>
    </div>
</section>

<style>
.success {
    padding: 6rem 5%;
    text-align: center;
    min-height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.success-content {
    max-width: 600px;
    margin: 0 auto;
}

.success-content i {
    font-size: 5rem;
    color: var(--accent-color);
    margin-bottom: 2rem;
}

.success-content h1 {
    color: var(--dark-color);
    margin-bottom: 1rem;
}

.success-content p {
    font-size: 1.2rem;
    color: #666;
    margin-bottom: 2rem;
}

.btn-primary {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, var(--primary-color), #ff8fa3);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: var(--transition);
    display: inline-block;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 107, 139, 0.3);
}
</style>

<?php include '../includes/footer.php'; ?>