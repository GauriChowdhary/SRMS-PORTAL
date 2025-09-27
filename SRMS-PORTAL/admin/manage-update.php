<?php
include_once("config/db.php");
$id=$_GET['id'];
if(isset($_POST['submit'])){
    $classname = $_POST['classname'];
    $classnameinnumeric = $_POST['classnameinnumeric'];
    $section = $_POST['section'];
    $sql = "UPDATE  tbl_create SET classname='$classname',classnameinnumeric='$classnameinnumeric',section='$section' WHERE id='$id'";
    $query= mysqli_query($con,$sql);
    if($query){
        header("location: manage-class.php");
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
$sql2="SELECT*FROM tbl_create WHERE id='$id'";
$query2 = mysqli_query($con,$sql2);
$row= mysqli_fetch_assoc($query2);

?>
    <div class="container-fluid lazy bg-white py-3">
     <div class="row">
        <div class="col-lg-3 ctext mt-2">
            <h3>Update Student Class</h3>
        </div>
      </div>
    </div>

    <div class="container-fluid cform min-vh-100 ">
        <div class="row">
            <div class="col-lg-6 cinput border border rounded-2 py-3 ">
                <h5 class="ms-1 mt-3">Update Student Class</h5>

                <form action="" method="post">
                <label for="" class="form-label ms-1 cfont">Class Name</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="classname"  value="<?php echo$row['classname']?>">
                <p><i class="ms-1">Eg- Third, Fourth, Fifth, Sixth etc</i></p>
                </div>

                <label for="" class="form-label ms-1 cfont">Class Name in Numeric</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="classnameinnumeric"  value="<?php echo$row['classnameinnumeric']?>">
                <p><i class="ms-1">Eg- 1, 2, 3, 4 etc</i></p>
                </div>

                <label for="" class="form-label ms-1 cfont">Section</label>
                <div class="col-lg-12">
                <input type="text" class="form-control" name="section" value="<?php echo$row['section']?>">
                <p><i class="ms-1">Eg- A, B, C, D etc</i></p>
                </div>
                <div class="col-lg-4 pb-5">
                <button input type="submit" name="submit" class="form-button text-white bg-success border border-0 rounded-1 px-3 py-2 mt-2">Update <i
                        class="fa-solid fa-check ms-1"></i></button>

                </form>

                
               </div>
            </div>

        </div>
    </div>
    
</body>
</html>

