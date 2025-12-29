<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <link rel="stylesheet" href="index.css">
    <style>
        /* Your existing CSS */
    </style>
</head>
<body>
<div class="signup-container">
    <div class="signup-image">
        <img src="images/signup.jpeg" alt="Sign Up Image">
    </div>
    <div class="signup-form">
        <h2>Sign Up</h2>
        <form id="signup-form" action="signup.php" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
            </div>
            <input type="hidden" name="signup" value="true">
            <button type="button" id="signup-button">Sign Up</button>
        </form>
        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</div>

<script>
    document.getElementById('signup-button').addEventListener('click', function (e) {
        e.preventDefault(); // Prevent default form submission

        // Check if any field is empty
        var username = document.getElementById('username').value.trim();
        var email = document.getElementById('email').value.trim();
        var password = document.getElementById('password').value.trim();
        var confirmPassword = document.getElementById('confirm-password').value.trim();

        if (username === '' || email === '' || password === '' || confirmPassword === '') {
            alert('Please fill in all fields.');
            return;
        }

        var options = {
            "key": "rzp_test_am9IFDEdwwEhOY", 
            "amount": "19900", 
            "currency": "INR",
            "name": "MovieHub",
            "description": "Pay to MovieHub",
            "image": "https://cdn.pixabay.com/photo/2023/01/12/04/36/cinema-7713265_640.png",
            "handler": function (response){
                // After successful payment, submit the form
                document.getElementById('signup-form').submit();
            },
            "prefill": {
                "name": username,
                "email": email
            },
            "theme": {
                "color": "#F37254"
            }
        };

        var rzp1 = new Razorpay(options);
        rzp1.open();
    });
</script>
</body>
</html>
