<?php

include_once("manage-class1.php");
include_once("config/db.php");
$id = $_GET['id'];
$sql="DELETE FROM tbl_create WHERE id='$id'";
$query= mysqli_query($con,$sql);
if($query){
    header("location:manage-class.php");
}

?>