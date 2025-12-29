<?php
include('connection.php');
session_start();

// Ensure the session variables are set
if (!isset($_SESSION['otp_email']) || !isset($_SESSION['UserId'])) {
    die("Session variables are not set. Please try again.");
}

$email = $_SESSION['otp_email'];
$session = $_SESSION['UserId'];

// Handle the update form submission
if (isset($_POST['update'])) {
    $password = $_POST['pasw'];
    // echo $password;
    // echo 'jghghj';
    // Validate password
    if (empty($password)) {
        echo "Password cannot be empty.";
        return;
    }
    
    // Update query
    $query = "UPDATE movieuser SET pass='$password' ,cpass='$password' WHERE userID='$session'";
    $result = mysqli_query($con, $query);

    // Check if the query was successful
    if ($result) {
        echo '<script>alert("Update .");</script>';
        header('location:login.php');
    } else {
        echo '<script>alert("Update Failed.");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Details</title>
    <link rel="stylesheet" href="update.css">
     <style>
        * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: #f7f7f7;
}

.update-container {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    max-width: 400px;
    width: 100%;
    text-align: center;
}

h2 {
    margin-bottom: 20px;
    color: #333333;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

label {
    text-align: left;
    font-size: 14px;
    color: #555555;
}

input[type="email"],
input[type="text"],
input[type="password"],
input[type="submit"] {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #cccccc;
    font-size: 16px;
}

input[type="email"]:focus,
input[type="text"]:focus,
input[type="password"]:focus {
    border-color: #007BFF;
    outline: none;
}

input[type="submit"] {
    background-color: #007BFF;
    color: #ffffff;
    border: none;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #0056b3;
}

@media (max-width: 600px) {
    .update-container {
        padding: 20px;
        max-width: 100%;
    }

    h2 {
        font-size: 24px;
    }

    input[type="email"],
    input[type="text"],
    input[type="password"],
    input[type="submit"] {
        font-size: 14px;
    }
}

    </style> 
</head>
<body>
    <div class="update-container">
        <h2>Update Details</h2>
        <form id="updateForm" action="#" method="post">
            <label for="email"> Your email address:</label>
            <input type="email" id="email" value="<?php echo $_SESSION['otp_email'] ; ?>" name="email" disabled >
            
            <label for="userid">Enter your User ID:</label>
            <input type="text" id="userid" value="<?php echo $_SESSION['UserId'];  ?>" name="userid" disabled >
            
            <label for="password">Enter your new password:</label>
            <input type="text" id="password" name="pasw" >
            
            <input type="submit" value="Update" name="update">
        </form>
    </div>
</body>
</html>
