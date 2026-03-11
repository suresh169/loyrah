<?php session_start();
include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="apple-touch-icon" href="images/logo.png">
    <link rel="shortcut icon" href="images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Laryoh Fashion</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Modern Trendy Contact Styles */
        :root {
            --primary: #2c3e50;
            --accent: #e74c3c;
            --bg-body: #f8f9fa;
            --card-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            --input-bg: #f8f9fa;
            --hero-gradient: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d); /* Example trendy gradient, but let's stick to a sophisticated one */
            --hero-gradient-2: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Inter', sans-serif;
            color: #333;
            overflow-x: hidden;
        }

        .contact-hero {
            background: #111; /* Fallback */
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            color: white;
            padding: 8rem 2rem 10rem;
            text-align: center;
            margin-top: 0; /* Header is likely fixed/transparent */
            position: relative;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        }

        .contact-hero h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -1.5px;
            background: linear-gradient(to right, #ffffff, #a8c0ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .contact-hero p {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            font-weight: 300;
            line-height: 1.6;
        }

        .contact-container {
            max-width: 1200px;
            margin: -8rem auto 4rem;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 2rem;
            position: relative;
            z-index: 10;
            align-items: stretch; /* Make them equal height */
        }

        /* Glassmorphism / Dark Card for Info */
        .contact-info-card {
            background: rgba(15, 32, 39, 0.95);
            backdrop-filter: blur(10px);
            color: white;
            padding: 3.5rem 2.5rem;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Decorative circle */
        .contact-info-card::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(231, 76, 60, 0.2), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            gap: 1.2rem;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #4facfe;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }
        
        .info-item:hover .info-icon {
            transform: rotateY(180deg);
            background: #4facfe;
            color: white;
        }

        .info-content h3 {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 0.3rem;
            color: #bdc3c7;
            font-weight: 600;
        }

        .info-content p {
            font-size: 1.1rem;
            line-height: 1.5;
            font-weight: 400;
            color: #fff;
        }

        /* Form Card */
        .contact-form-card {
            background: white;
            padding: 3.5rem;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            position: relative;
        }

        .contact-form-card h2 {
            margin-bottom: 0.5rem;
            color: var(--primary);
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .form-subtitle {
            display: block;
            margin-bottom: 2.5rem;
            color: #7f8c8d;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #34495e;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 2px solid #eef2f7;
            background-color: #f8faff;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            color: #2c3e50;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            background-color: white;
            border-color: #4facfe;
            box-shadow: 0 0 0 4px rgba(79, 172, 254, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(44, 62, 80, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(44, 62, 80, 0.3);
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
        }

        @media (max-width: 900px) {
            .contact-container {
                grid-template-columns: 1fr;
                margin-top: -3rem;
                gap: 2rem;
            }
            
            .contact-hero {
                padding-bottom: 6rem;
                padding-top: 6rem;
                clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
            }

            .contact-hero h1 {
                font-size: 2.8rem;
            }

            .contact-info-card, .contact-form-card {
                padding: 2rem;
            }
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="contact-hero">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you. Here's how you can reach us.</p>
    </section>

    <div class="contact-container">
        <!-- Contact Information (Left Side on Desktop) -->
        <div class="contact-info-card">


            <div class="info-item">
                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="info-content">
                    <h3>Address</h3>
                    <p>
                        <a href="https://maps.app.goo.gl/1ULdRrPBiPGxYowP8" target="_blank" style="color: inherit; text-decoration: none; transition: color 0.3s;">
                            Opposite to Santhiya hospital,<br>Ganesapuram.
                        </a>
                    </p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                <div class="info-content">
                    <h3>Let's Talk</h3>
                    <p>+91 90879 68376</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <div class="info-content">
                    <h3>General Support</h3>
                    <p><a href="mailto:laryoh1119@gmail.com" style="text-decoration: none; color: white;">laryoh1119@gmail.com</a></p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="far fa-clock"></i></div>
                <div class="info-content">
                    <h3>Opening Hours</h3>
                    <p>Mon - Sat: 10:00 AM - 9:00 PM<br>Sun: 11:00 AM - 6:00 PM</p>
                </div>
            </div>

            <div style="margin-top: 3rem; display: flex; gap: 2rem; align-items: center; justify-content: center;">
                <a href="https://www.instagram.com/laryoh_fashion?utm_source=qr&igsh=MWhxaDRmcXd5ejh0NQ==" target="_blank" class="social-icon-link" style="color: white; font-size: 2rem; transition: all 0.3s ease;">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://wa.me/919087968376" target="_blank" class="social-icon-link" style="color: white; font-size: 2rem; transition: all 0.3s ease;">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>

        <!-- Contact Form (Right Side on Desktop) -->
        <div class="contact-form-card">
            <h2>Send us a Message</h2>
            <?php
            $success = false;
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $name = $conn->real_escape_string($_POST['name']);
                $email = $conn->real_escape_string($_POST['email']);
                $message = $conn->real_escape_string($_POST['message']);

                // Create table if not exists (quick fix for robustness)
                $conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    message TEXT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )");

                $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
                if ($conn->query($sql)) {
                    $success = true;
                }
            }
            ?>

            <?php if ($success): ?>
                <div
                    style="background: #e8f5e9; color: #2e7d32; padding: 1rem; margin-bottom: 2rem; border-radius: 8px; border-left: 4px solid #2e7d32; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Success!</strong><br>
                        Your message has been sent successfully. We will get back to you soon.
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="name@example.com">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" required placeholder="How can we help you today?"></textarea>
                </div>
                <button type="submit" class="submit-btn">
                    <span>Send Message</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>



    <?php include 'footer.php'; ?>

    <script src="js/script.js"></script>
</body>

</html>