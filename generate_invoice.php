<?php
session_start();
include 'db.php'; 

// --- 1. Get Order ID and Fetch Main Order Data ---
$order_id = $_GET['order_id'] ?? 0;

if (!$order_id || !is_numeric($order_id)) {
    die("Invalid or missing Order ID.");
}

$order = null;
$items = [];

// Fetch main order details
$sql_order = "SELECT * FROM orders WHERE id = ?";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("i", $order_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();

if ($result_order->num_rows > 0) {
    $order = $result_order->fetch_assoc();

    // Fetch order items
    $sql_items = "SELECT * FROM order_items WHERE order_id = ?";
    $stmt_items = $conn->prepare($sql_items);
    $stmt_items->bind_param("i", $order_id);
    $stmt_items->execute();
    $result_items = $stmt_items->get_result();

    while ($row = $result_items->fetch_assoc()) {
        $items[] = $row;
    }
    $stmt_items->close();
} else {
    die("Order #$order_id not found.");
}
$stmt_order->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= $order_id ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Base styles for screen and print */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f9;
            color: #333;
            display: flex;
            justify-content: center;
        }
        .invoice-box {
            max-width: 800px;
            background: #fff;
            padding: 40px;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #facc15;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #facc15;
            font-size: 36px;
            margin: 0;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }
        .info-box {
            width: 48%;
        }
        .info-box p {
            margin: 0 0 5px 0;
            font-size: 14px;
        }
        .info-box strong {
            display: block;
            margin-bottom: 10px;
            color: #555;
            font-size: 16px;
        }

        /* Table Styling */
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .item-table th, .item-table td {
            border: 1px solid #eee;
            padding: 12px;
            text-align: left;
        }
        .item-table th {
            background-color: #facc15;
            color: #333;
            font-weight: 700;
        }
        .item-table .qty, .item-table .price, .item-table .total {
            text-align: right;
        }
        
        /* Totals Summary */
        .totals-row {
            border-top: 2px solid #333;
        }
        .totals-row td {
            font-weight: 700;
            padding: 12px;
        }
        .totals-row .total-label {
            text-align: right;
            border: none;
        }
        .totals-row .grand-total {
            background-color: #333;
            color: white;
            font-size: 18px;
            border: none;
        }

        /* Print Specific Styles */
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .invoice-box {
                box-shadow: none;
                border: none;
            }
            .print-button {
                display: none; /* Hide button when printing */
            }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    
    <div class="header">
        <div>
            <h1>INVOICE</h1>
            <p style="margin-top: 5px; font-size: 14px;">Delicious Restaurant | Order ID: <strong>#<?= $order['id'] ?></strong></p>
        </div>
        <div style="text-align: right;">
            <strong style="color: #333; font-size: 18px;">Invoice Date:</strong>
            <p style="font-size: 14px;"><?= date('F j, Y, g:i a', strtotime($order['order_date'] ?? 'now')) ?></p>
        </div>
    </div>

    <div class="info-section">
        <div class="info-box">
            <strong>Billed To:</strong>
            <p><?= htmlspecialchars($order['customer_name']) ?></p>
            <p>Mobile: <?= htmlspecialchars($order['customer_mobile']) ?></p>
           
        </div>
        <div class="info-box">
            <strong>Delivery Address:</strong>
            <p><?= nl2br(htmlspecialchars($order['customer_address'])) ?></p>
        </div>
    </div>

    <table class="item-table">
        <thead>
            <tr>
                <th style="width: 50%;">Product Details</th>
                <th class="qty" style="width: 15%;">Quantity</th>
                <th class="price" style="width: 15%;">Unit Price</th>
                <th class="total" style="width: 20%;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td class="qty"><?= $item['quantity'] ?></td>
                <td class="price">$<?= number_format($item['price'], 2) ?></td>
                <td class="total">$<?= number_format($item['subtotal'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
            
            <!-- Grand Total Row -->
            <tr class="totals-row">
                <td colspan="3" class="total-label">GRAND TOTAL:</td>
                <td class="total grand-total">$<?= number_format($order['billing_amount'], 2) ?></td>
            </tr>
        </tbody>
    </table>

   <!-- <div style="text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #eee;">
        <p style="font-size: 14px;">Thank you for your order! Please pay the amount due upon delivery.</p>
    </div>   -->
    
    <div style="text-align: center; margin-top: 30px;" class="print-button">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #facc15; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
            <i class="fas fa-print"></i> Print / Save as PDF
        </button>
    </div>

</div>

</body>
</html>