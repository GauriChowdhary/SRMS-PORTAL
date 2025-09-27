<?php
include_once("config/db.php");
session_start();
if(isset($_POST['submit'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $sql="SELECT * FROM tbl_lock WHERE username ='$username' and password ='$password'";
    $query = mysqli_query($con,$sql);
    $match = mysqli_num_rows($query);
    if($match){
        $_SESSION['username'] = $username;
        header("location: panel.php");
        
       
    }else{
        echo"Invalid username or password" ;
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400;1,700&family=Assistant:wght@200..800&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>
    <div class="container-fluid ">
        <div class="container">
            <div class="row inner">

             <h2 class="text-center pt-lg-5 pt-md-5 pt-sm-5">School Result Management system</h2>
        <div class="col-lg-6 bg-white ms-auto mx-auto rounded-2 mt-lg-5 mt-md-5 mt-sm-3 main">
            <h4 class="text-center pt-4">Admin Login</h4>
            <form action=""  method="post" class="ms-lg-5 ms-md-5 ms-sm-0  mt-5 ">

                <label for="" class="form-label ms-lg-3 ms-md-3 ms-sm-0">Username</label>
                <div class="col-lg-9 col-md-9   ms-lg-3 ms-md-3 ms-sm-0">
                    <input type="text" class="form-control" placeholder="Username" name="username">

                </div>
                <div class="col-lg-9 col-md-9 mt-lg-3 mt-md-3 mt-sm-3 ms-lg-3 ms-md-3 ms-md-0">
                    <label for="" class="form-label ms-1">Password</label>

                    <input type="password" class="form-control" placeholder="Password" name="password">
                </div>
                <div class="col-lg-4 ms-auto pb-5">
                <button  type="submit" name="submit" class="form-button text-white bg-success border border-0 rounded-1 px-3 py-2 mt-4">Sign in <i
                        class="fa-solid fa-check"></i></button>

               </div>
            </form>

            
        </div>



            </div>
        </div>
       

    </div>

    </div>
    </div>

</body>

</html>