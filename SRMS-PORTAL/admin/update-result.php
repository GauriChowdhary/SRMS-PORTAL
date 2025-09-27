<?php
include_once("config/db.php");
$rollid = $_GET['rollid'];
if(isset($_POST['submit'])){
   
    $subjectname = $_POST['subjectname'];
    $subjectcode = $_POST['subjectcode'];
    $totalmarks = $_POST['totalmarks'];
    $grade = $_POST['grade'];
    $overallresult = $_POST['overallresult'];
    $anyposition = $_POST['anyposition'];
 for($i = 0; $i<count($subjectname); $i++){
    $id = $_POST['id'][$i];
 $sql= "UPDATE tbl_result SET  subjectname = '{$subjectname[$i]}' , subjectcode = '{$subjectcode[$i]}' , totalmarks = '{$totalmarks[$i]}' , grade = '{$grade[$i]}' , overallresult= '$overallresult' , anyposition = '$anyposition' WHERE id ='$id'";
 $query = mysqli_query($con , $sql);}
if($query){
   header("location:manage-result.php");
 }else{
    echo "data not sent";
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
    <link rel="stylesheet" href="css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400;1,700&family=Assistant:wght@200..800&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">


</head>

<body>

<?php

$sql2 = "SELECT*FROM tbl_result WHERE rollid='$rollid'";
$query2 = mysqli_query($con , $sql2);



$sql3 ="SELECT *FROM tbl_result WHERE rollid = '$rollid'";
$query3 = mysqli_query($con, $sql3);
$studentData = mysqli_fetch_assoc($query2);


?>
    <div class="container-fluid py-3">
        <div class="row">
            <div class="col-lg-3 ctext mt-2">
                <h3>Declare Result</h3>
            </div>
        </div>
    </div>

    <div class="container-fluid cform min-vh-100 ">
        <div class="row">
            <div class="col-lg-7 cinput border border rounded-2 py-3 mt-5 ">
                <h5 class="ms-1 mt-3">Fill the info</h5>

                <form action="" method="post">
                    <label for="" class="form-label ms-1 cfont">Class

                    </label>

                    <div class="col-lg-12">
                        <select name="" id="Class" class="form-select" name="class" >
                            <option value="">Select Class</option>

                            <option value="">First Section-C</option>
                            <option value="">Second Section-B</option>
                            <option value="">Fourth Section-C</option>
                            <option value="">Sixth Section-B</option>
                            <option value="">Seventh Section-B</option>
                            <option value="">Eighth Section-A</option>
                            <option value="">Tenth Section-D</option>

                        </select>
                        <!-- <input type="text" class="form-control" name="classname" placeholder="Select Class" > -->


                    </div>

                    <label for="" class="form-label ms-1 cfont mt-3">Student Name</label>
                    <div class="col-lg-12">
                        <input type="text" class="form-control" name="studentname">

                    </div>

                    <label for="" class="form-label ms-1 cfont mt-3">Roll Id</label>
                    <div class="col-lg-12">
                        <input type="text" class="form-control" name="rollid" value="<?php echo$studentData['rollid']?>" >

                    </div>

                    <h6 class="cfont ms-1 mt-3">Below you can add marks obtained by students in each subject</h6>

                    <div class="container-fluid">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="table-responsive mt-3 ms-0">
                                        <table class="table table-bordered table-hover " id="subjecttable">
                                            <thead class="table-success">
                                                <tr>
                                                    
                                                    <td>Subject Name </td>
                                                    <td>Subject Code</td>
                                                    <td>Total Marks</td>
                                                    <td>Marks Obtained</td>
                                                    <td>Grade</td>
                                                </tr>
                                            </thead>
                                            <tbody class="table-group-divider">
                                                <?php while($row = mysqli_fetch_assoc($query2)) {?>
                                                     <input type="hidden" name="id[]" value="<?php echo $row['id']; ?>">


                                                    
                                                    <td>
                                                       <input type="text" name="subjectname[]" value="<?php echo$row['subjectname']?>">

                                                    </td>
                                                    <td>
                                                        <input type="text" name="subjectcode[]" value="<?php echo$row['subjectcode'] ?>">
                                                    </td>


                                                    <td>
                                                        <input type="number" name="totalmarks[]" value="<?php echo$row['totalmarks']  ?>">
                                                    </td>

                                                    <td>

                                                        <input type="number" name="marksobtained[]" value="<?php echo$row['marksobtained']  ?>">

                                                    </td>
                                                    <td>
                                                        <input type="text" name="grade[]" value="<?php echo$row['grade']   ?>">
                                                    </td>
                                                  

                                                </tr>
                                               <?php }?>

                                            </tbody>
                                       

                                        </table>

                                             <button input type="button" onclick="addrow()"
                                    class="form-button text-white bg-warning border border-0 rounded-1 px-3 py-2 ">+Add subject<i class="fa-solid fa-check ms-1"></i></button>

                                    </div>

                                   
                                </div>
                            </div>
                        </div>
                    </div>


                    <label for="" class="form-label ms-1 cfont mt-3" >Overall Result</label>
                    <div class="col-lg-12">
                        <input type="text" class="form-control" name="overallresult" value="<?php echo$studentData['overallresult']   ?>">

                        <label for="" class="form-label ms-1 cfont mt-3">Any Position</label>
                        <div class="col-lg-12">
                            <input type="text" class="form-control"  name="anyposition" value="<?php echo$studentData['anyposition'] ?>">


                            <div class="col-lg-4 pb-5">
                                <button input type="submit" name="submit"
                                    class="form-button text-white bg-danger border border-0 rounded-1 px-3 py-2 mt-4">Declare
                                    Result<i class="fa-solid fa-check ms-1"></i></button>

                </form>


            </div>
        </div>

    </div>
    </div>

    <script>
function addrow(){
    let table = document.getElementById("subjecttable");
    let newrow = table.insertRow();
    let fields = ['subjectname[]','subjectcode[]', 'totalmarks[]' ,'marksobtained[]','grade[]'];

    for(i = 0; i<fields.length; i++ ){
        let cell = newrow.insertCell(i);
        cell.innerHTML = '<input type ="text" name="' + fields[i] +'">';
    }

}


    </script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>