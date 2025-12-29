<?php
include('connection.php');
session_start();
$session=  $_SESSION['UserId'];
$moviedb=$_SESSION['movieid'];
if(!$session){
    header('location:login.php');
}
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the eleid from the POST request
    $eleid = isset($_POST['eleid']) ? $_POST['eleid'] : '';
   $id= $eleid;
   $mydb=$moviedb;
   
   $query="SELECT *FROM $mydb WHERE id ='$id' ";
   $data=mysqli_query($con,$query);
   $found=mysqli_num_rows($data);
   
   if($found){
    // echo 'okkkkk';
    // echo '<script>alert("Movie added");</script>';
   }else{
   
    $query="INSERT INTO $mydb VALUES('$id')";
    $data=mysqli_query($con,$query);
    echo $id;
   }
  
} else {
    echo 'Invalid request method';
}
?>