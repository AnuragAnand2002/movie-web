<?php
include('connection.php');
session_start();
$session=  $_SESSION['UserId'];
// $moviedb=$_SESSION['movieid'];
$userId=$_GET['userID'];
// echo $userId;
if(!$session){
    header('location:login.php');
}
$query="SELECT *FROM  movieuser WHERE userID ='$session' ";
$data=mysqli_query($con,$query);
$found=mysqli_num_rows($data);
// echo $found;
$row = mysqli_fetch_assoc($data);


if(isset($_POST['update'])){
    // =$_GET['userID'];  
    //    echo $userId ;
    if (isset($_POST['update'])) {
        $name = $_POST['username'];
        $email = $_POST['email'];
        $pas=$_POST['passw'];
        $cpas=$_POST['cpassw'];
       
        $name_parts = explode(' ', $name);
        $first_name = $name_parts[0];
        $last_name = $name_parts[1];
        // Validate the form inputs
        if (empty($name) || empty($email)) {
            echo '<script>alert("Please fill in all fields.");</script>';
        } else {
            // Update the user information in the database
            $query = "UPDATE movieuser SET Uname=' $first_name',lastname='$last_name', email='$email',pass='$pas',cpass='$cpas' WHERE userID='$session'";
            $data = mysqli_query($con, $query);
    
            if ($data) {
                // header('location:home.php');
                echo '<script>alert("Update .");</script>';
                header('location:home.php');
            } else {
                echo '<script>alert("Update Failed.");</script>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User Information</title>
     <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 20px;
        }
        .update-form {
            max-width: 400px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .update-form h2 {
            text-align: center;
            color: #333;
        }
        .update-form label {
            display: block;
            margin-bottom: 8px;
            color: #666;
        }
        .update-form input[type="text"],
        .update-form input[type="email"],
        .update-form input[type="password"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .update-form input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .update-form input[type="submit"]:hover {
            background-color: #45a049;
        } 
    </style>
</head>
<body>
    <div class="update-form">
        <h2>Update User Information</h2>
        <form action="#" method="post">
            <!-- <input type="hidden" name="userid" value="<?php echo isset($_GET['userid']) ? $_GET['userid'] : ''; ?>"> -->
            
            <label for="username">Username:</label>
            <input type="text" value="<?php echo $_SESSION['Uname'] . ' ' . $_SESSION['Lname'];?>" id="username" name="username" required><br><br>
            
            <label for="email">Email:</label>
            <input type="email" value="<?php echo $row['email']; ?>" id="email" name="email" required><br><br>
            
            <label for="password">Password:</label>
            <input type="text" value="<?php echo $row['pass']; ?>" id="password" name="passw" required><br><br>
            
            <label for="confirm_password">Confirm Password:</label>
            <input type="text" value="<?php echo $row['cpass']; ?>" id="confirm_password" name="cpassw" required><br><br>
            
            <input type="submit" value="Update" name="update">
        </form>
    </div>
</body>
</html>