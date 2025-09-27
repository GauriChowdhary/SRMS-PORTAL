<?php
include_once("dashboard.php");
include_once("config/db.php");
if(isset($_POST['submit'])){
    $currentpassword = $_POST['currentpassword'];
    
    $password = $_POST['password'];

    $sql = "SELECT * FROM tbl_lock WHERE password='$currentpassword'";
    $query = mysqli_query($con, $sql);
    $match = mysqli_num_rows($query);
    if($match){
        $sql2 = "UPDATE tbl_lock SET password='$password' WHERE password='$currentpassword'";
        $query2 = mysqli_query($con, $sql2);
       if($query2){
echo "<script>alert('Password has been changed!')</script>";
header("loaction:admin-logout.php");
       }else{
echo "<script>alert('Password not changed!')</script>";

       }
    }else{
       echo "Somthing Went Wrong:(";
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    <div class="container-fluid lazy bg-white py-3">
     <div class="row">
        <div class="col-lg-3 ctext mt-lg-2 mt-md-2 mt-sm-4">
            <h3>Admin Change Password</h3>
        </div>
      </div>
    </div>

    <div class="container-fluid mt-lg-5 cform min-vh-100 ">
        <div class="row">
            <div class="col-lg-6 cinput cinput3 border border rounded-2 py-3 ">
                <h5 class="ms-1 mt-3">Admin Change Password</h5>

                <form action="" method="post">
                <label for="" class="form-label ms-1 cfont mt-2">Current Password</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="currentpassword" >
                
                </div>

                <label for="" class="form-label ms-1 cfont mt-3">New Password</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="password">
                
                </div>

                <label for="" class="form-label ms-1 cfont mt-3">Confirm Password</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="confirmpassword">
                </div>
                <div class="col-lg-4 pb-5">
                <button  type="submit" name="submit" class="form-button text-white bg-success border border-0 rounded-1 px-3 py-2 mt-4">Change<i
                        class="fa-solid fa-check ms-1"></i></button>

                </form>

                
               </div>
            </div>

        </div>
    </div>
    
</body>
</html>




<!-- <?php
// include_once("dashboard.php");
// include_once("config/db.php");
// if(isset($_POST['submit'])){
//     $currentpassword=$_POST['currentpassword'];
//     $newpassword =$_POST['newpassword'];
//     $confirmpassword =$_POST['confirmpassword'];

//     $sql="UPDATE tbl_front SET newpassword='$newpassword', confirmpassword='$confirmpassword'";
//     $query= mysqli_query($con,$sql);
//     if($query){
//         echo"password is updated";
//     }else{
//         echo"password is not updated";
//     }
// }
// ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../index.css">
</head>

<body>

<?php
// $sql2="SELECT*FROM tbl_front";
// $query2 = mysqli_query($con,$sql2);
// $row= mysqli_fetch_assoc($query2);

// ?>


    <div class="container-fluid py-3">
     <div class="row">
        <div class="col-lg-3 ctext mt-2">
            <h3>Admin Change Password</h3>
        </div>
      </div>
    </div>

    <div class="container-fluid cform min-vh-100">
        <div class="row">
            <div class="col-lg-6 cinput border border rounded-2 py-3 mt-5">
                <h5 class="ms-1 mt-3">Admin Change Password</h5>

                <form action="" method="post">
                <label for="" class="form-label ms-1 cfont mt-2">Current Password</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="currentpassword"  value="<?php echo$row['currentpassword']?>" >
                
                </div>

                <label for="" class="form-label ms-1 cfont mt-3">New Password</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="newpassword">
                
                </div>

                <label for="" class="form-label ms-1 cfont mt-3">Confirm Password</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="confirmpassword">
                </div>
                <div class="col-lg-4 pb-5">
                <button input type="submit" name="submit" class="form-button text-white bg-success border border-0 rounded-1 px-3 py-2 mt-4">Change<i
                        class="fa-solid fa-check ms-1"></i></button>

                </form>

                
               </div>
            </div>

        </div>
    </div>
    
</body>
</html>



 -->
