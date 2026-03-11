<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions | Laryoh Fashion</title>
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
    <h1 class="policy-title">Terms & Conditions</h1>
    
    <div class="policy-content">
        <p>Welcome to <strong>Laryoh Fashion</strong>. These terms and conditions outline the rules and regulations for the use of our website.</p>

        <h3>1. Intellectual Property</h3>
        <p>Unless otherwise stated, Laryoh Fashion owns the intellectual property rights for all material on this website. All intellectual property rights are reserved.</p>

        <h3>2. User Obligations</h3>
        <p>By using this website, you agree not to use it for any illegal or unauthorized purpose. You must not transmit any worms or viruses or any code of a destructive nature.</p>

        <h3>3. Limitation of Liability</h3>
        <p>In no event shall Laryoh Fashion, nor any of its officers, directors, and employees, be liable for anything arising out of or in any way connected with your use of this website.</p>

        <h3>4. Governing Law</h3>
        <p>These Terms will be governed by and interpreted in accordance with the laws of India, and you submit to the non-exclusive jurisdiction of the state and federal courts located in Coimbatore for the resolution of any disputes.</p>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
