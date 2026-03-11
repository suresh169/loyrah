<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Policy | Laryoh Fashion</title>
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
    <h1 class="policy-title">Return & Refund Policy</h1>
    
    <div class="policy-content">
        <p>At <strong>Laryoh Fashion</strong>, we want you to be completely satisfied with your purchase. If you are not entirely happy, we're here to help.</p>

        <h3>1. Returns</h3>
        <p>You have 7 calendar days to return an item from the date you received it. To be eligible for a return, your item must be unused and in the same condition that you received it.</p>

        <h3>2. Refunds</h3>
        <p>Once we receive your item, we will inspect it and notify you that we have received your returned item. If your return is approved, we will initiate a refund to your original method of payment.</p>

        <h3>3. Shipping for Returns</h3>
        <p>You will be responsible for paying for your own shipping costs for returning your item. Shipping costs are non-refundable.</p>

        <h3>4. Contact Support</h3>
        <p>If you have any questions on how to return your item to us, please contact us at support@laryohfashion.com.</p>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
