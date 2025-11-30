<?php
session_start();
include 'db.php'; 
include('header.php'); 

// --- 1. Fetch All Orders ---
// Using ORDER BY id DESC (assuming 'order_date' column is still missing, 
// using ID for chronological order as a fix)
$orders_sql = "SELECT * FROM orders ORDER BY id DESC";
$orders_result = $conn->query($orders_sql);

// --- 2. Fetch Order Items Function ---
function getOrderItems($conn, $order_id) {
    $items_sql = "SELECT * FROM order_items WHERE order_id = ?";
    $stmt = $conn->prepare($items_sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items_result = $stmt->get_result();
    
    $items = [];
    while ($row = $items_result->fetch_assoc()) {
        $items[] = $row;
    }
    $stmt->close();
    return $items;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Order Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .table-admin {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background-color: white;
        }
        .table-admin thead th {
            background-color: #343a40; /* Dark header */
            color: white;
            border: none;
            vertical-align: middle;
        }
        .table-admin tbody tr {
            transition: background-color 0.2s;
        }
        .table-admin tbody tr:hover {
            background-color: #f1f1f1;
        }
        /* Style for the collapsible detail rows */
        .order-detail-row {
            padding: 0;
            background-color: #f7f7f7;
        }
        .order-detail-table {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<section class="container py-5 mt-5">
    <h2 class="text-center mb-5 fw-bold text-dark"><i class="fas fa-chart-line me-2"></i>Order Management Dashboard</h2>

    <?php if ($orders_result && $orders_result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle table-borderless table-admin">
                <thead>
                    <tr>
                        <th style="width: 5%">Items</th>
                        <th style="width: 10%">Invoice</th>
                        <th style="width: 10%">Order ID</th>
                        <th style="width: 15%">Customer Name</th>
                        <th style="width: 10%">Total</th>
                        <th style="width: 35%">Address</th>
                        <th style="width: 15%">Mobile</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders_result->fetch_assoc()): 
                        $items = getOrderItems($conn, $order['id']);
                    ?>
                        <!-- Main Order Row -->
                        <tr>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDetail<?= $order['id'] ?>" aria-expanded="false" aria-controls="collapseDetail<?= $order['id'] ?>">
                                    <i class="fas fa-list-ul"></i>
                                </button>
                            </td>
                            <td class="text-center">
                                <!-- NEW: Invoice Button -->
                                <a href="generate_invoice.php?order_id=<?= $order['id'] ?>" target="_blank" class="btn btn-sm btn-warning fw-bold" title="View Printable Invoice">
                                    <i class="fas fa-receipt"></i>
                                </a>
                            </td>
                            <td class="fw-bold">#<?= $order['id']; ?></td>
                            <td><?= htmlspecialchars($order['customer_name']); ?></td>
                            <td class="text-warning fw-bold">$<?= number_format($order['billing_amount'], 2); ?></td>
                            <td><?= htmlspecialchars($order['customer_address']); ?></td>
                            <td><?= htmlspecialchars($order['customer_mobile']); ?></td>
                        </tr>

                        <!-- Collapsible Detail Row -->
                        <tr class="collapse order-detail-row" id="collapseDetail<?= $order['id'] ?>">
                            <td colspan="7" class="p-3">
                                <div class="p-3 order-detail-table">
                                    <h6 class="mb-3 text-dark">Order Items (<?= count($items); ?> different items)</h6>
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr class="table-secondary">
                                                <th>Item</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Price/Unit</th>
                                                <th class="text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($items as $item): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($item['product_name']); ?></td>
                                                    <td class="text-center"><?= $item['quantity']; ?></td>
                                                    <td class="text-end">$<?= number_format($item['price'], 2); ?></td>
                                                    <td class="text-end fw-bold">$<?= number_format($item['subtotal'], 2); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center mt-5 p-4 rounded-3">
            <i class="fas fa-inbox me-2"></i> No orders have been placed yet.
        </div>
    <?php endif; ?>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<footer>
    <p>© 2025 Delicious Restaurant | Admin Panel</p>
</footer>
</body>
</html>