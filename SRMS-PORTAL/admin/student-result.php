<?php
include_once("config/db.php");
$rollid = $_GET['rollid']; 

$sql2 = "SELECT*FROM tbl_result WHERE rollid='$rollid'";
$query2 = mysqli_query($con , $sql2);

$sql3 ="SELECT *FROM tbl_result WHERE rollid = '$rollid'";
$query3 = mysqli_query($con, $sql3);
$studentData = mysqli_fetch_assoc($query2);


$sql4 = "SELECT*FROM tbl_student WHERE rollid ='$rollid'";
$query4 = mysqli_query($con, $sql4);
$StudentInfo = mysqli_fetch_assoc($query4);



?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<style>


</style>

<body>
    <div class="container">
        <div class="row ">

            <div class="col-lg-7  ms-auto mx-auto studentwal pt-4">
                <div class="col-lg-3   logo mt-lg-3 mt-md-3">
                    <img src="images/Oakwood High School Emblem (1).png" alt="" width="40%" height="120px">
                </div>
                <div class=" text-center  text-black">
                    <h2>Oakwood High School</h2>
                </div>
                <div class=" text-center text-black">
                    <h3>Punjabi Bagh Delhi-110059</h3>
                </div>
                <div class="text-center text-black">
                    <h4>Annual Examination Marksheet (2023-24)</h4>
                </div>
                <div>
                    <ul class="list-unstyled mt-lg-5 mt-md-5"><b>
                            <li class="ms-3 " name="fullname"> Student Name-
                                <?php echo$StudentInfo['fullname'];?>
                            </li>
                            <li class="ms-3" name="class"> Class-
                                <?php echo$StudentInfo['class'];?>
                            </li>
                            <li class="ms-3" name="rollid"> Rollid-
                                <?php echo$StudentInfo['rollid'];?>
                            </li>
                            <li class="ms-3" name="fathername">Father's Name-
                                <?php echo$StudentInfo['fathername'];?>
                            </li>
                            <li class="ms-3" name="mothername"> Mother's Name-
                                <?php echo$StudentInfo['mothername'];?>
                            </li>
                            <li class="ms-3" name="dob"> Date Of Birth-
                                <?php echo$StudentInfo['dob'];?>
                            </li>
                        </b>
                    </ul>
                </div>

                <table class=" table table-bordered text-center " style=" border:2px solid black;" width="50%">

                    <tr>

                        <td rowspan="2" class="pt-4"><b>Subject</b></td>
                        <td colspan="3"><b>Annual Report</b></td>

                    </tr>
                    <tr>
                        <td><b>Max.Marks</b></td>
                        <td><b>Obt.Marks</b></td>
                        <td><b>Grade</b></td>

                    </tr>
                    <?php while($row = mysqli_fetch_assoc($query2)){?>
                    <tr>
                        <td> <b>
                                <?php echo $row['subjectname'];?>
                            </b></td>
                        <td> <b>
                                <?php echo $row['totalmarks'];?>
                            </b></td>
                        <td> <b>
                                <?php echo $row['marksobtained'];?>
                            </b></td>
                        <td> <b>
                                <?php echo $row['grade'];?>
                            </b></td>
                    </tr>
                    <?php } ?>


                </table>

                <div>
                    <b>
                        <p class="ms-3">Overall Result-
                            <?php echo$studentData['overallresult'];?>
                        </p>
                        <p class="ms-3"> Any Position-
                            <?php echo$studentData['anyposition'];?>
                        </p>
                    </b>
                </div>

                <div class=" text-center d-flex justify-content-between  mt-5">

                    <p class="ms-3"><b>Class Teacher
                            <br>
                            (Signature)
                        </b>
                    </p>

                    <p><b>Guardian
                            <br>
                            (Signature)</b>
                    </p>

                    <p class="me-3"><b>Principal
                            <br>
                            (Signature)</b>
                    </p>

                </div>
            </div>

            
        </div>
    </div>
    <div class="col-lg-3">
                <button onclick="window.print()" class="btn btn-primary print">Print/Download</button>
            </div>







</body>

</html>