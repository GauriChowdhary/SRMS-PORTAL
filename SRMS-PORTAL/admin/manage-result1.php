<?php
include_once("config/db.php");
$sql = "SELECT rollid, 
               GROUP_CONCAT(CONCAT(subjectname, '-', marksobtained, '/' ,totalmarks ) SEPARATOR ', ') as Subjects,
               overallresult, 
               AnyPosition
        FROM tbl_result
        GROUP BY rollid";

$query = mysqli_query($con, $sql);

?>