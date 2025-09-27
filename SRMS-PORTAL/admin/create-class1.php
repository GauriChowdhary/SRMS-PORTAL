<?php
include_once("config/db.php");
if(isset($_POST['submit'])){
    $classname = $_POST['classname'];
    $classnameinnumeric = $_POST['classnameinnumeric'];
    $section = $_POST['section'];
    $sql = "INSERT INTO tbl_create (classname, classnameinnumeric, section) VALUES('$classname', '$classnameinnumeric', '$section')";
    $query= mysqli_query($con,$sql);
    if($query){
        echo "data sent";
    }else{
        echo "data not sent";
    }
}

?>