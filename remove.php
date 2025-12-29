<?php
session_start();
include('connection.php');
$session= $_SESSION['i_data'];
$moviedb= $_SESSION['movieid'];
// echo $session;
if(!$session){
    header('location:login.php');
}
error_reporting(0);
?>

<?php
include('connection.php');
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    // echo $id;
    $query="DELETE FROM $moviedb WHERE id = '$id' ";
    $data =mysqli_query($con, $query);
    if($data){
        header('location:watchlist.php');
    }else{
        echo "not delete";
    }
}

?>