<?php

include_once("config/db.php");
$id=$_GET['id'];
if(isset($_POST['submit'])){
    $fullname = $_POST['fullname'];
    $mothername = $_POST['mothername'];
    $fathername = $_POST['fathername'];
    $rollid = $_POST['rollid'];
    $emailid = $_POST['emailid'];
    $gender = $_POST['gender'];
    $class = $_POST['class'];
    $dob = $_POST['dob'];
    $sql = "UPDATE tbl_student SET fullname='$fullname' , mothername='$mothername', fathername='$fathername', rollid='$rollid' , emailid='$emailid' , gender='$gender', class='$class' , dob='$dob' WHERE id='$id'";
    $query= mysqli_query($con,$sql);
    if($query){
        header("location:manage-student.php");
    }else{
        echo"data not sent";
    }
    
}
include_once("dashboard.php");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" type="text/css" href="index.css"> -->
    <link rel="stylesheet" href="../css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400;1,700&family=Assistant:wght@200..800&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">


</head>
<body>
    <?php
    $sql2="SELECT*FROM tbl_student WHERE id='$id'";
    $query2 = mysqli_query($con,$sql2);
    $row = mysqli_fetch_assoc($query2);



?>
<div class="container-fluid lazy bg-white py-3">
     <div class="row">
        <div class="col-lg-3 ctext mt-2">
            <h3>Student Admission</h3>
        </div>
      </div>
    </div>

    <div class="container-fluid cform min-vh-100">
        <div class="row">
            <div class="col-lg-6 cinput border border rounded-2 py-3 ">
                <h5 class="ms-1 mt-3">Fill the Student info</h5>

                <form action="" method="post">
                <label for="" class="form-label ms-1 cfont">Full Name</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="fullname" value="<?php echo$row['fullname']?>">
                
                </div>

                <label for="" class="form-label ms-1 cfont">Mother's Name</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="mothername" value="<?php echo$row['mothername']?>">
                
                </div>

                <label for="" class="form-label ms-1 cfont">Father's Name</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="fathername" value="<?php echo$row['fathername']?>">
                
                </div>

                <label for="" class="form-label ms-1 cfont mt-2">Roll Id</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="rollid" value="<?php echo$row['rollid']?>">
                
                </div>

                <label for="" class="form-label ms-1 cfont mt-2">Email Id</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="emailid" value="<?php echo$row['emailid']?>">
                
                </div>
                <label for=""  class="ms-1 cfont mt-2" name="gender" value="<?php echo$row['gender']?>">Gender</label>
                   <div class="col-lg-12">
                    <input type="radio" class="form-radio-input" id="male" value="male" name="gender"  >Male
                    <input type="radio" class="form-radio-input" id="female" value="female" name="gender" >Female
                    <input type="radio" class="form-radio-input" id="Others" value="others" name="gender" >Others
                    </div>
                <label for="" class="form-label ms-1 cfont mt-2">Class</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="class" value="<?php echo$row['class']?>">
                </div>
                <label for="" class="form-label ms-1 cfont mt-2">DOB</label>
                <div class="col-lg-12">
                <input type="date" class="form-control" name="dob" value="<?php echo$row['dob']?>">
                </div>
                <div class="col-lg-4 pb-5">
                <button input type="submit" name="submit" class="form-button text-white bg-warning border border-0 rounded-1 px-3 py-2 mt-3">Add <i
                        class="fa-solid fa-plus ms-1"></i></button>

                </form>


                

                
               </div>
            </div>

        </div>
    </div>

    
</body>
</html>