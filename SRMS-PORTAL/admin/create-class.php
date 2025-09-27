<?php
include_once("dashboard.php");
include_once("create-class1.php");
// session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/index.css">
</head>
<body>
    <div class="container-fluid lazy  bg-white  py-3 py-md-4">
     <div class="row">
        <div class="col-lg-3  ctext  mt-2 ">
            <h3>Create Student Class</h3>
        </div>
      </div>
    </div>

    <div class="container-fluid cform mt-lg-5 min-vh-100 ">
        <div class="row">
            <div class="col-lg-6 cinput border border rounded-2 py-3 ">
                <h5 class="ms-1 mt-3">Create Student Class</h5>

                <form action="" method="post">
                <label for="" class="form-label ms-1 cfont">Class Name</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="classname" >
                <p><i class="ms-1">Eg- Third, Fourth, Fifth, Sixth etc</i></p>
                </div>

                <label for="" class="form-label ms-1 cfont">Class Name in Numeric</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="classnameinnumeric">
                <p><i class="ms-1">Eg- 1, 2, 3, 4 etc</i></p>
                </div>

                <label for="" class="form-label ms-1 cfont">Section</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="section">
                <p><i class="ms-1">Eg- A, B, C, D etc</i></p>
                </div>
                <div class="col-lg-4 pb-5">
                <button input type="submit" name="submit" class="form-button text-white bg-success border border-0 rounded-1 px-3 py-2 mt-2">Submit <i
                        class="fa-solid fa-check ms-1"></i></button>

                </form>

                
               </div>
            </div>

        </div>
    </div>
    
</body>
</html>