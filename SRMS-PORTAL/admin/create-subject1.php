<?php
include_once("config/db.php");
if(isset($_POST['submit'])){
    $subjectname = $_POST['subjectname'];
    $subjectcode = $_POST['subjectcode'];
    $sql = "INSERT INTO tbl_subject (subjectname, subjectcode) VALUES ('$subjectname', '$subjectcode')";
    $query= mysqli_query($con,$sql);
    if($query){
        echo "data sent";
    }else{
        echo "data not sent";
    }
}

?>