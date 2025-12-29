<?php
  session_start();
//   error_reporting(0)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <!-- <link rel="stylesheet" href="styles.css"> -->
     <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
        }

        .login-container {
            display: flex;
            flex-direction: row;
            width: 800px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); 
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        .login-image {
            flex: 1;
        }

        .login-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .login-form {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background-color: #007BFF;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .signup-link {
            margin-top: 15px;
            text-align: center;
            color: #007BFF;
        }

        .signup-link a {
            color: #007BFF;
            text-decoration: none;
            font-weight: bold;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
        .forgetpas{
            margin-top: 15px;
            text-align: center;
            color:#FF0000;
        }
        .forgetpas a{
            color: #FF0000;
            text-decoration: none;
            font-weight: bold;
        }
        .forgetpas a:hover{
            text-decoration: underline;
        }
   </style> 
</head>
<body>
   <div class="login-container"> 
        <div class="login-image">
            <img src="images/login.jpg" alt="Login Image">
        </div>
        <div class="login-form">
            <h2>Login</h2>
            <form action="#" method="post">
                <div class="form-group">
                    <label for="username">UserId</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" name="login">Login</button>
            </form>
            <div class="signup-link">
                Don't have an account? <a href="index.php">Sign Up</a>
            </div>
            <div class="forgetpas">forgot password?<a href="forgetpassw.php">forgot</a></div>
        </div>
    </div>
</body>
</html>
<?php
    include('connection.php');
    if(isset($_POST['login'])){
     $ide=$_POST['username'];
     $pas=$_POST['password'];
    $pay='okk';
     $query="SELECT *FROM  movieuser WHERE userID ='$ide' && pass ='$pas' && payment='1'";
     $data=mysqli_query($con,$query);
     $found=mysqli_num_rows($data);
    
     $mtv="SELECT Uname,lastname,email,Mid,Tid,payment FROM movieuser WHERE userID='$ide'";
     $mtvdata=mysqli_query($con,$mtv);
    $result=[];
    while ($row = mysqli_fetch_assoc($mtvdata)) {
        $result[] = $row;
    }
    // if( $result[0]['payment']!=1){
    //     echo '<script>alert("subscription expired");</script>';
    //     header('location:index.php');
    // }
    if (!empty($result)) {
        $_SESSION['email'] = $result[0]['email'];
        $_SESSION['Uname']= $result[0]['Uname'];
        $_SESSION['Lname']=$result[0]['lastname'];
        $_SESSION['tvid']=$result[0]['Tid'];
        $_SESSION['movieid']=$result[0]['Mid'];

    } else {
        echo "No results found.";
    }

     if($found){
       $_SESSION['UserId']=$ide;
       header('location:home.php');
     }
      else{
         echo '<script>alert("Invalid ID or password or subscription expired");</script>';
      }
    }
?>