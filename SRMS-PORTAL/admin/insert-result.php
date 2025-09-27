<?php
include_once("config/db.php");

if(isset($_POST['submit'])){
    $rollid = $_POST['rollid'];
    $subjectname = $_POST['subjectname'];
    $subjectcode = $_POST['subjectcode'];
    $totalmarks = $_POST['totalmarks'];
    $marksobtained = $_POST['marksobtained'];
    $grade = $_POST['grade'];
    $overallresult = $_POST['overallresult'];
    $anyposition = $_POST['anyposition'];
    for($i = 0; $i<count($subjectname); $i++){
    $sql = "INSERT INTO tbl_result ( rollid, subjectname, subjectcode, totalmarks, marksobtained, grade, overallresult, anyposition) VALUES('$rollid','{$subjectname[$i]}', '{$subjectcode[$i]}', '{$totalmarks[$i]}', '{$marksobtained[$i]}', '{$grade[$i]}', '$overallresult', '$anyposition')";
    $query = mysqli_query($con,$sql);}
    if($query){
        echo"data sent";
    }else{
        echo"data not sent";
    }
}


?>
