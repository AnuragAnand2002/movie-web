<?php
session_start(); 
include('connection.php');
include('test.php');
// error_reporting(0);
if(isset($_POST['signup'])){
  $name = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $cpassword = $_POST['confirm-password'];

//    echo $name,$email,$password,$cpassword;  
if($password!=$cpassword) {
  return;
}
    $name_parts = explode(' ', $name);
    
    $first_name = $name_parts[0];
    $last_name = $name_parts[1];
    
  $useID= $first_name.rand(100,999);
  $tablenameTv=$useID.'Tv';
  $tablenameMovie=$useID.'Movie';

//   echo $tablenameMovie;
$mydb='movieuser';
$query="INSERT INTO $mydb VALUES('$first_name','$last_name','$email','$password','$cpassword','$tablenameMovie','$tablenameTv','$useID','1')";
$data=mysqli_query($con,$query);
//   echo $tablenameTv;
 
  $sqlM = 'CREATE TABLE ' . $tablenameMovie . '(id VARCHAR(30) NOT NULL)';
  $sqlT = 'CREATE TABLE ' . $tablenameTv . '(id VARCHAR(30) NOT NULL)';
  
  if ($con->query($sqlM) === TRUE) {
    // echo "Table  created successfully";
} else {
    // echo "Error creating table: " . $conn->error;
}
if ($con->query($sqlT) === TRUE) {
    // echo "Table  created successfully";
} else {
    // echo "Error creating table: " . $conn->error;
}
  if($data){
    echo '<script>alert("okkkkkk");</script>';
    $_SESSION['email']=$email;
    $_SESSION['UserId']=$useID;
    $_SESSION['Uname']=$first_name;
    $_SESSION['Lname']= $last_name;
    $_SESSION['tvid']=$tablenameTv;
    $_SESSION['movieid']=$tablenameMovie;
    header('location:home.php');
//   echo 'okkkk';
    
smtp_mailer(
  $email,
  'Payment and Signup Successful on MovieHub',
  'Dear '.$first_name.',

<p>We hope this message finds you well.</p>

<p>We are pleased to inform you that your payment and signup process on MovieHub has been successfully completed. You are now all set to enjoy a wide range of movies, exclusive content, and more on our platform.</p>

Your account details are as follows:</p>

<p>UserID:'.$useID.'</p>
<p>Email Address: '.$email.'</p>
<p>Thank you for choosing MovieHub . Should you have any questions or require assistance, please do not hesitate to contact our customer support team at wrk20234@gmail.com.</p>

<p>Enjoy your movie-watching experience!</p>

<p>Best regards,</p>

<p>MovieHub</p>'

);

  }
   else{
      echo '<script>alert("email is already in use");</script>';
   }
}
?>
