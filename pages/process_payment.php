<?php
session_start();
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../vendor/stripe/stripe-php/init.php';

// Set Stripe API key
\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

// Check if cart exists
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: ../index.php');
    exit;
}

// Get cart data
$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $stripe_token = $_POST['stripeToken'];

    // Validate input
    if (empty($customer_name) || empty($email) || empty($phone) || empty($address) || empty($stripe_token)) {
        $_SESSION['error'] = 'All fields are required.';
        header('Location: checkout.php');
        exit;
    }

    try {
        // Create charge
        $charge = \Stripe\Charge::create([
            'amount' => intval($total * 100), // Amount in cents
            'currency' => 'usd',
            'description' => 'Order from Sweet Delights',
            'source' => $stripe_token,
            'metadata' => [
                'customer_name' => $customer_name,
                'email' => $email,
                'phone' => $phone,
            ]
        ]);

        // Save order to database
        $items_json = json_encode($cart);
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, email, phone, address, items_json, total, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$customer_name, $email, $phone, $address, $items_json, $total]);

        $order_id = $pdo->lastInsertId();

        // Send confirmation email
        $to = $email;
        $subject = 'Order Confirmation - Sweet Delights';
        $message = "Thank you for your order!\n\nOrder ID: $order_id\n\nOrder Details:\n";
        foreach ($cart as $item) {
            $message .= $item['name'] . ' × ' . $item['quantity'] . ' = $' . number_format($item['price'] * $item['quantity'], 2) . "\n";
        }
        $message .= "\nTotal: $" . number_format($total, 2) . "\n\nYour order will be processed soon. We'll send you updates via email.";

        $headers = 'From: hello@sweetdelights.com' . "\r\n" .
                   'Reply-To: hello@sweetdelights.com' . "\r\n" .
                   'X-Mailer: PHP/' . phpversion();

        mail($to, $subject, $message, $headers);

        // Clear cart
        unset($_SESSION['cart']);

        // Redirect to success page
        $_SESSION['success'] = 'Payment successful! Your order has been placed.';
        header('Location: order_success.php');
        exit;

    } catch (\Stripe\Exception\CardException $e) {
        $_SESSION['error'] = 'Card error: ' . $e->getMessage();
        header('Location: checkout.php');
        exit;
    } catch (\Stripe\Exception\InvalidRequestException $e) {
        $_SESSION['error'] = 'Invalid request: ' . $e->getMessage();
        header('Location: checkout.php');
        exit;
    } catch (\Stripe\Exception\ApiConnectionException $e) {
        $_SESSION['error'] = 'Network error: ' . $e->getMessage();
        header('Location: checkout.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['error'] = 'An error occurred: ' . $e->getMessage();
        header('Location: checkout.php');
        exit;
    }
} else {
    header('Location: checkout.php');
    exit;
}
?>