<?php
include_once("config/db.php");
include_once("dashboard.php");
$sql= "SELECT COUNT(*)  total_classes FROM tbl_create";
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($query);
$total_classes = $row['total_classes'];

$sql2 = "SELECT COUNT(*) total_subjects FROM tbl_subject";
$query = mysqli_query($con , $sql2);
$row = mysqli_fetch_assoc($query);
$total_subjects = $row['total_subjects'];


$sql3 = "SELECT COUNT(*) total_students FROM tbl_student";
$query = mysqli_query($con , $sql3) ;
$row = mysqli_fetch_assoc($query);
$total_students = $row['total_students'];


$sql4 ="SELECT COUNT(*) total_results FROM tbl_result";
$query = mysqli_query($con , $sql4);
$row = mysqli_fetch_assoc($query);
$total_results = $row['total_results'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    
     <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
     

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link rel="stylesheet" href="../css/index.css">


        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400;1,700&family=Assistant:wght@200..800&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
            rel="stylesheet">
</head>

<body class="ii">

<div class="container-fluid lazy overall bg-white py-3">
     <div class="row">
        <div class="col-lg-3 ctext bg-white mt-2">
            <h3>Overall Data</h3>
        </div>
      </div>
    </div>


<div class="container-fluid cform2 min-vh-100  ">
    <div class="row ">
        <div class="col-lg-10 col-md-8 justify-content-around d-flex  me-0  pan  ">
            <div class="col-lg-4 col-md-4 bg-primary border rounded-3  text-center py-3 box" ><h2>Total Classes</h2><h2 id="demo"><?php echo $total_classes; ?></h2></div>
            <div class="col-lg-4 col-md-4 border rounded-3 bg-success text-center py-3 box"><h2>Total Subjects</h2><h2 id="demo2"><?php echo $total_subjects;  ?></h2></div>
        </div>
        <div class="col-lg-10 col-md-8 justify-content-around d-flex  me-0  pan pan2">
            <div class="col-lg-4 col-md-4 border rounded-3  bg-danger text-center py-3 box"><h2>Total Students</h2><h2 id="demo3"><?php echo $total_students;   ?></h2></div>
            <div class="col-lg-4 col-md-4 border rounded-3  bg-secondary text-center py-3 box"><h2>Total Result</h2><h2 id="demo4"><?php echo $total_results;   ?></h2></div>
        </div>
    </div>
</div>



<script>
    let target= document.getElementById("demo");
    let count = 0;
    let total_classes = <?php echo $total_classes ;?>;

    let st= setInterval(function(){
        target.innerHTML = ++count;
        if(count == total_classes){
            clearInterval(st);
        }
    }, 100);



    let target2 = document.getElementById("demo2");
    let count2 = 0;
    let total_subjects = <?php echo $total_subjects ; ?>;

    let dt= setInterval(function(){
        target2.innerHTML = ++count2;
        if(count2 == total_subjects){
            clearInterval(dt);
        }
    }, 100);



    let target3 = document.getElementById("demo3");
    let count3 = 0;
    let total_students = <?php echo $total_students  ;?>;

    let ft= setInterval(function(){
        target3.innerHTML = ++count3;
        if(count3 == total_students){
            clearInterval(ft);
        }
    }, 100);


    let target4 = document.getElementById("demo4");
    let count4 = 0;
    let total_results = <?php echo $total_results  ;?>;



    let gt= setInterval(function(){
        target4.innerHTML= ++count4;
        if(count4 == total_results){
            clearInterval(gt);
        }
    }, 100);

</script>
    
    
</body>




</html>