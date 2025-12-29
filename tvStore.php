
<?php
include('connection.php');
session_start();

$session= $_SESSION['i_data'];
$tvdb=$_SESSION['tvid'];

if(!$session){
    header('location:login.php');
}
error_reporting(0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $showId = isset($_POST['showId']) ? $_POST['showId'] : '';
    $id= $showId;
   $mydb=$tvdb;

   $query="SELECT *FROM $mydb WHERE id ='$id' ";
   $data=mysqli_query($con,$query);
   $found=mysqli_num_rows($data);
   
   if($found){
    // echo 'okkkkk';
    // echo '<script>alert("Movie added");</script>';
   }else{
   
    $query="INSERT INTO $mydb VALUES('$id')";
    $data=mysqli_query($con,$query);
    // echo $id;
   }
//    $query="INSERT INTO $mydb VALUES('$id')";
//    $data=mysqli_query($con,$query);
   
} else {
    echo 'Invalid request method';
}
?>