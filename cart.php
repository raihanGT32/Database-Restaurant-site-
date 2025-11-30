<?php
session_start();
include 'db.php'; 
include('header.php');

// Initialize variables
$cart = $_SESSION['cart'] ?? [];
$grand_total = 0;

// Handle quantity update
if (isset($_POST['update_quantity'])) {
    $index = $_POST['index'];
    $qty = max(1, intval($_POST['quantity']));
    $_SESSION['cart'][$index]['quantity'] = $qty;
    header("Location: cart.php");
    exit;
}

// Handle item remove
if (isset($_GET['remove'])) {
    $removeIndex = $_GET['remove'];
    unset($_SESSION['cart'][$removeIndex]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart | Delicious Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        .cart-table th {
            background-color: #f8f9fa;
        }
        .cart-summary {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
        }
        .update-btn {
            border: none;
            background: none;
            color: #0d6efd;
            cursor: pointer;
            font-size: 14px;
        }
        .remove-btn {
            color: red;
            font-size: 18px;
            text-decoration: none;
        }
        .remove-btn:hover {
            color: darkred;
        }
        button.btn-warning a {
            text-decoration: none;
            color: black;
        }
        button.btn-warning a:hover {
            color: black;
        }
    </style>
</head>

<body>
<section class="container py-5 mt-5">
    <h2 class="text-center mb-5 fw-bold text-dark">Your Order Summary</h2>

    <?php if (empty($cart)): ?>
        <div class="alert alert-info text-center">
            Your cart is currently empty. 
            <a href="index.php#menu" class="alert-link">Start ordering here!</a>
        </div>
    <?php else: ?>

        <div class="row">

            <div class="col-lg-8">

                <div class="table-responsive">
                    <table class="table table-hover cart-table">
                        <thead>
                            <tr class="text-center">
                                <th>Item</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php foreach ($cart as $index => $item): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $grand_total += $subtotal;
                        ?>
                            <tr class="align-middle text-center">

                                <td class="text-start fw-bold"><?= htmlspecialchars($item['name']); ?></td>
                                <td>$<?= number_format($item['price'], 2); ?></td>

                                <td>
                                    <form method="POST" class="d-flex flex-column align-items-center">
                                        <input type="hidden" name="index" value="<?= $index; ?>">
                                        <input type="number" name="quantity" 
                                               value="<?= $item['quantity']; ?>" 
                                               min="1"
                                               class="form-control form-control-sm"
                                               style="width: 70px;">
                                        <button type="submit" name="update_quantity" class="update-btn mt-1">
                                            Update
                                        </button>
                                    </form>
                                </td>

                                <td class="fw-bold">$<?= number_format($subtotal, 2); ?></td>

                                <td>
                                    <a href="cart.php?remove=<?= $index; ?>" class="remove-btn" title="Remove Item">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php#menu" class="btn btn-outline-dark">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="cart-summary shadow-sm">
                    <h4 class="mb-4">Order Totals</h4>
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Subtotal</span>
                            <span>$<?= number_format($grand_total, 2); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between fw-bold">
                            <span>Grand Total</span>
                            <span class="fs-4 text-warning">$<?= number_format($grand_total, 2); ?></span>
                        </li>
                    </ul>

                    <button class="btn btn-warning btn-lg w-100 fw-bold text-dark">
                        <a href="checkout.php">Order Now</a>
                    </button>
                </div>
            </div>

        </div>

    <?php endif; ?>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<footer>
    <p class="text-center mt-4">© 2025 Delicious Restaurant | All Rights Reserved</p>
</footer>

</body>
</html>
