<?php
include('connection.php');
session_start();
$tvdb=$_SESSION['tvid'];
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    echo $id;
    $query="DELETE FROM $tvdb WHERE id = '$id' ";
    $data =mysqli_query($con, $query);
    if($data){
        header('location:watchlist.php');
    }else{
        echo "not delete";
    }
}
// <button class="remove-button"  onclick=>Remove</button>
?>