<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | Laryoh Fashion</title>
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
        .policy-content ul {
            margin-bottom: 1rem;
            padding-left: 1.5rem;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="policy-container">
    <h1 class="policy-title">Privacy Policy</h1>
    
    <div class="policy-content">
        <p>At <strong>Laryoh Fashion</strong>, we value your privacy and are committed to protecting your personal data. This Privacy Policy explains how we collect, use, and safeguard your information when you visit our website.</p>

        <h3>1. Information We Collect</h3>
        <p>We may collect personal identification information from Users in several ways, including, but not limited to, when Users visit our site, register, place an order, or subscribe to our newsletter.</p>
        <ul>
            <li>Name and contact information</li>
            <li>Billing and shipping addresses</li>
            <li>Payment details (processed securely via encrypted gateways)</li>
            <li>Browser and device information</li>
        </ul>

        <h3>2. How We Use Your Information</h3>
        <p>We use the information we collect to:</p>
        <ul>
            <li>Process and fulfill your orders</li>
            <li>Improve our customer service and website experience</li>
            <li>Send periodic emails regarding your orders or promotional offers</li>
            <li>Secure our platform against fraud</li>
        </ul>

        <h3>3. Protecting Your Data</h3>
        <p>We adopt appropriate data collection, storage, and processing practices and security measures to protect against unauthorized access, alteration, disclosure, or destruction of your personal information and transaction data.</p>

        <h3>4. Contact Us</h3>
        <p>If you have any questions about this Privacy Policy, please contact us at support@laryohfashion.com.</p>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
