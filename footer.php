<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enhanced Footer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .footer {
            position: fixed;
            background-color: #2c2c55;
            color: white;
            padding: 10px 10px;
            text-align: center;
            position: relative;
            /* bottom: 0; */
            /* height: 10%; */
            /* width: 100%; */
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2);
        }

        .footer .social-icons {
            margin: 20px 0;
        }

        .footer .social-icons a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 24px;
            transition: transform 0.3s, color 0.3s;
        }

        .footer .social-icons a:hover {
            color: #FF6347; /* Tomato color for hover */
            transform: scale(1.2);
        }

        .footer .social-icons a i {
            border: 2px solid white;
            padding: 10px;
            border-radius: 50%;
        }

        .footer p {
            margin: 10px 0;
            font-size: 16px;
        }

        .footer p a {
            color: #FF6347; /* Tomato color for links */
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer p a:hover {
            color: #FFA07A; /* Light Salmon color for hover */
        }

        .footer .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 10px;
        }

        .footer .footer-links a {
            color: #FF6347; /* Tomato color for links */
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer .footer-links a:hover {
            color: #FFA07A; /* Light Salmon color for hover */
        }

        .footer-bottom {
            margin-top: 20px;
            font-size: 14px;
            color: #ccc;
        }
    </style>
</head>
<body>
    <div class="footer">
        <div class="social-icons">
            <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin"></i></a>
        </div>
        <div class="footer-links">
            <a href="about.html">About Us</a>
            <a href="contact.html">Contact</a>
            <a href="services.html">Services</a>
            <a href="faq.html">FAQ</a>
        </div>
        <p>&copy; 2024 Your Company. All rights reserved.</p>
        <p><a href="privacy-policy.html">Privacy Policy</a> | <a href="terms.html">Terms of Service</a></p>
        <div class="footer-bottom">
            <!-- <p>Designed with ♥ by Your Company</p> -->
        </div>
    </div>
</body>
</html>
