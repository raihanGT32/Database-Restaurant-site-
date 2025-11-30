<?php
session_start();
include 'db.php';
include('header.php');

// --- 1. Calculate Grand Total ---
$cart = $_SESSION['cart'] ?? [];
$grand_total = 0;

foreach ($cart as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}

// --- 2. Handle Checkout Submission ---
$order_status_message = '';
$order_placed = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && $grand_total > 0) {

    // Sanitize input
    $customer_name = trim($_POST['customer_name']);
    $customer_mobile = trim($_POST['customer_mobile']);
    $customer_address = trim($_POST['customer_address']);

    // Validate empty fields
    if ($customer_name === "" || $customer_mobile === "" || $customer_address === "") {
        $order_status_message = "Please fill all required fields.";
    } else {

        // Logged-in user ID or NULL
        $user_id = $_SESSION['user_id'] ?? null;

        // Prepare secure SQL query
        $stmt = $conn->prepare("
            INSERT INTO orders (user_id, customer_name, customer_mobile, customer_address, billing_amount) 
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "isssd",
            $user_id,
            $customer_name,
            $customer_mobile,
            $customer_address,
            $grand_total
        );

        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;

            // Clear cart
            unset($_SESSION['cart']);

            $order_status_message = 
                "Thank you, $customer_name! Your order #$order_id for $" .
                number_format($grand_total, 2) . " has been successfully placed.";

            $order_placed = true;
        } else {
            $order_status_message = "Error placing order: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Delicious Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-container {
            max-width: 900px;
        }
        .order-summary-card {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
        }
    </style>
</head>
<body>

<section class="container py-5 mt-5 checkout-container mx-auto">
    <h2 class="text-center mb-5 fw-bold text-dark">Final Checkout</h2>

    <!-- Status Message -->
    <?php if ($order_status_message): ?>
        <div class="alert <?= $order_placed ? 'alert-success' : 'alert-danger'; ?> text-center mb-4">
            <?= htmlspecialchars($order_status_message); ?>
        </div>

        <?php if ($order_placed): ?>
            <div class="text-center">
                <a href="index.php" class="btn btn-warning btn-lg fw-bold">Return to Home</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!$order_placed && $grand_total > 0): ?>

        <div class="row g-4">

            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="card p-4 order-summary-card">
                    <h4 class="card-title text-dark">Your Total Order</h4>
                    <hr>
                    <ul class="list-group list-group-flush mb-4">
                        <?php foreach ($cart as $item): ?>
                            <li class="list-group-item d-flex justify-content-between bg-transparent">
                                <span><?= htmlspecialchars($item['name']); ?> x<?= $item['quantity']; ?></span>
                                <span>$<?= number_format($item['price'] * $item['quantity'], 2); ?></span>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between fw-bold fs-5 bg-transparent pt-3">
                            <span>Billing Amount</span>
                            <span class="text-warning">$<?= number_format($grand_total, 2); ?></span>
                        </li>
                    </ul>
                </div>

                <!-- Back to Cart -->
                <div class="mt-3 text-center">
                    <a href="cart.php" class="btn btn-outline-dark w-100">Review & Edit Cart</a>
                </div>
            </div>

            <!-- Customer Details -->
            <div class="col-lg-7">
                <div class="card p-4 shadow-sm">
                    <h4 class="card-title">Delivery Details</h4>
                    <p class="text-muted">Please confirm your contact and delivery information.</p>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="customer_name" required
                                   value="<?= htmlspecialchars($_SESSION['username'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="tel" class="form-control" name="customer_mobile" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Delivery Address</label>
                            <textarea class="form-control" name="customer_address" rows="3" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold text-dark">
                            Place Order - Pay $<?= number_format($grand_total, 2); ?>
                        </button>
                    </form>

                </div>
            </div>

        </div>

    <?php elseif (!$order_placed && $grand_total == 0): ?>

        <div class="alert alert-warning text-center">
            Your cart is empty. Please add items before checking out.
            <a href="index.php#menu" class="alert-link">Back to Menu</a>
        </div>

    <?php endif; ?>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<footer>
    <p>© 2025 Delicious Restaurant | All Rights Reserved</p>
</footer>

</body>
</html>
