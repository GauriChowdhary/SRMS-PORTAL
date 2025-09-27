<?php
include_once("config/db.php");
$id=$_GET['id'];
if(isset($_POST['submit'])){
    $subjectname = $_POST['subjectname'];
    $subjectcode = $_POST['subjectcode'];
    
    $sql = "UPDATE  tbl_subject SET subjectname='$subjectname',subjectcode='$subjectcode' WHERE id='$id'";
    $query= mysqli_query($con,$sql);
    if($query){
        header("location: manage-subject.php");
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
$sql2="SELECT*FROM tbl_subject WHERE id='$id'";
$query2 = mysqli_query($con,$sql2);
$row= mysqli_fetch_assoc($query2);

?>
<div class="container-fluid lazy bg-white py-3">
        <div class="row">
            <div class="col-lg-3 ctext mt-2">
                <h3>Subject Creation</h3>
            </div>
        </div>
    </div>

    <div class="container-fluid cform min-vh-100">
        <div class="row">
            <div class="col-lg-6 cinput border border rounded-2 py-4 ">
                <h5 class="ms-1 mt-4">Update Subject</h5>

                <form action="" method="post">
                    <label for="" class="form-label ms-1 cfont mt-2">Subject Name</label>
                    <div class="col-lg-12">
                        <input type="text" class="form-control" placeholder="Subject Name" name="subjectname"  value="<?php echo$row['subjectname']?>" >

                    </div>

                    <label for="" class="form-label ms-1 cfont mt-3">Subject Code</label>
                    <div class="col-lg-12">
                        <input type="text" class="form-control" name="subjectcode"  placeholder="Subject Code" value="<?php echo$row['subjectcode']?>"  >

                    </div>

                    <div class="col-lg-4 pb-5">
                        <button input type="submit" name="submit" class="form-button text-white bg-primary border border-0 rounded-1 px-3 py-2 mt-4">Submit <i
                                class="fa-solid fa-check ms-1"></i>
                            </button>

                    </div>

                </form>


            </div>


        </div>
    </div>


    
    
</body>
</html>