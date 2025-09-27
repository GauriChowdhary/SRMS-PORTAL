<?php

include_once("dashboard.php");
include_once("manage-student1.php");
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



    <!-- <link rel="stylesheet" href="../index.css"> -->
    <!-- <link rel="stylesheet" href="index.css"> -->
    
</head>

<body>
    <div class="container-fluid lazy bg-white py-3">
        <div class="row">
            <div class="col-lg-3 ctext mt-2">
                <h3>Manage Student</h3>
            </div>
        </div>
    </div>

    <div class="container-fluid cform mt-lg-5  min-vh-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-7  col-md-9 tdata tdata2" >
                    <div class="table-responsive ">
                        <table class="table table-bordered table-hover table-striped ">
                            <thead class="table-primary">
                                <tr>
                                    <td>S.no</td>
                                    <td>Student Name</td>
                                    <td>Mother'Name</td>
                                    <td>Father's Name</td>
                                    <td>Roll Id</td>
                                    <td>Class</td>
                                    <td>Reg date</td>
                                    <td>Action</td>
                                    
                                    
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">

                                <?php while($row = mysqli_fetch_assoc($query)){?>
                                <tr>
                                   <td>
                                        <?php echo $row['id'];  ?>
                                    </td>
                                    <td>
                                        <?php echo $row['fullname'];  ?>
                                    </td>
                                    <td>
                                        <?php echo $row['mothername'];  ?>
                                    </td>
                                    <td>
                                        <?php echo $row['fathername'];  ?>
                                    </td>
                                    <td>
                                        <?php echo $row['rollid'];  ?>
                                    </td>
                                    <td>
                                        <?php echo $row['class'];  ?>
                                    </td>
                                    <td>
                                        <?php echo $row['regdate'];  ?>
                                    </td>
                                    <td>
                                        <a href="update-student.php?id=<?php echo $row['id']; ?>"><button class="btn btn-primary px-4 ">Edit</button></a>
                                      
                                    </td>

                                    

                                </tr>


                                <?php } ?>
                                
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </div>

</body>

</html>




