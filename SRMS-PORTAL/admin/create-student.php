<?php
include_once("config/db.php");
if(isset($_POST['submit'])){
    $fullname = $_POST['fullname'];
    $mothername = $_POST['mothername'];
    $fathername = $_POST['fathername'];
    $rollid = $_POST['rollid'];
    $emailid = $_POST['emailid'];
    $gender = $_POST['gender'];
    $class = $_POST['class'];
    $dob = $_POST['dob'];
    $sql = "INSERT INTO tbl_student (fullname, mothername, fathername, rollid, emailid, gender, class, dob) VALUES('$fullname', '$mothername','$fathername','$rollid', '$emailid', '$gender', '$class', '$dob')";
    $query= mysqli_query($con,$sql);
    if($query){
        echo "data sent";
    }else{
        echo "data not sent";
    }
}






?>