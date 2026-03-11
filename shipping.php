<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Policy | Laryoh Fashion</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .policy-container {
            max-width: 1000px;
            margin: 120px auto 60px;
            padding: 0 2rem;
            min-height: 60vh;
        }
        .policy-title {
            font-family: var(--font-heading);
            color: var(--navy);
            margin-bottom: 2rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 1rem;
            font-size: 2.5rem;
        }
        .policy-content {
            line-height: 1.8;
            color: #444;
            font-size: 1.05rem;
        }
        .policy-content h3 {
            margin-top: 2rem;
            color: var(--navy);
            font-family: var(--font-heading);
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="policy-container">
    <h1 class="policy-title">Shipping Policy</h1>
    
    <div class="policy-content">
        <p>Thank you for shopping at <strong>Laryoh Fashion</strong>. Below are the terms and conditions that constitute our Shipping Policy.</p>

        <h3>1. Shipment Processing Time</h3>
        <p>All orders are processed within 2-3 business days. Orders are not shipped or delivered on weekends or holidays.</p>

        <h3>2. Shipping Rates & Delivery Estimates</h3>
        <p>Shipping charges for your order will be calculated and displayed at checkout. We strive to deliver all products within 5-7 business days depending on your location.</p>

        <h3>3. Shipment Confirmation & Order Tracking</h3>
        <p>You will receive a Shipment Confirmation email once your order has shipped containing your tracking number(s).</p>

        <h3>4. Damages</h3>
        <p>Laryoh Fashion is not liable for any products damaged or lost during shipping. If you received your order damaged, please contact the shipment carrier to file a claim.</p>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
