<?php
include('connection.php');
session_start();
 include('test.php');
error_reporting(0);
if (isset($_POST['update'])) {
    // $email = $_POST['email'];
    $userID = $_POST['userid'];
    
    $mtv="SELECT email,Uname FROM movieuser WHERE userID='$userID'";
    $mtvdata=mysqli_query($con,$mtv);
   $result=[];
   while ($row = mysqli_fetch_assoc($mtvdata)) {
       $result[] = $row;
   }
   $email= $result[0]['email'];
   $name =$result[0]['Uname'];
    $num = rand(1000, 9999);

    if ($userID!='') {
        // Store the OTP in the session
        $_SESSION['otp'] = $num;
        $_SESSION['otp_email'] = $email;
        $_SESSION['UserId']=$userID;
        // Send the OTP to the email

        $result = smtp_mailer(
            $email,
            'OTP Verification',
            '<p>Hey '.$name.',</p>
            <p>Welcome to MovieHub! Complete your email verification by using the following One-Time Password (OTP):</p>
            <p><strong>' . $num . '</strong></p>
            <p>If you find this email in your spam/promotion folder, please click on "Report Not as Spam."</p>
            <p>If you encounter any issues, please raise a support ticket <a href="your_support_ticket_link_here">here</a>.</p>
          
            <p>Happy Watching!</p>
            <p><strong>MovieHub</strong></p>'
        );
        // echo $result;
    
        if ($result == 'Sent') {
            echo '<script>alert("OTP sent successfully.");</script>';
        } else {
            // echo '<script>alert("Error sending OTP: ' . $result . '");</script>';
        }
    } else {
        echo '<script>alert("Please enter userID.");</script>';
    }
}

if (isset($_POST['otpbtn'])) {
    $otpV = $_POST['otp'];
    if($otpv==''){
        echo '<script>alert("Enter  OTP.");</script>';
    }
    if ($otpV == $_SESSION['otp']) {
        echo '<script>alert("OTP verified successfully!");</script>';
        header('location:fpass.php');
        unset($_SESSION['otp']);
    } else {
        echo '<script>alert("Invalid OTP.");</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="forget.css">
</head>
<body>
    <div class="forgot-password-container">
        <h2>Forgot Password</h2>
        <form id="forgotPasswordForm" action="#" method="post">
            <!-- <label for="email">Enter your email address:</label>
            <input type="email" id="email"  name="email" > -->
            <label for="userid">Enter your UserId:</label>
            <input type="text" id="userid"  name="userid" >
            <input type="submit" value="Update" name="update">
            <label for="userid">Enter your OTP:</label>
            <input type="text" id="userid" name="otp" >
            <input type="submit" value="verify" name="otpbtn">  
        </form>
    </div>
</body>
</html>