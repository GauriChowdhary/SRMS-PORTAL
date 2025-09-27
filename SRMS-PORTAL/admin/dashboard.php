<?php
session_start();
if(!isset($_SESSION['username']) || empty($_SESSION['username'])){
    header("Location:home.php");
    exit();
   
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" href="../index.css"> -->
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


    <div class="container-fluid   bg-white pop">
        <div class="row d-flex justify-content-between ">
            <div class="col-lg-3 col-md-3  ms-3 dhead ">
                <h5> SRMS | Admin</h5>

            </div>
            <div class="col-lg-3 col-md-3 text-end   dhead2">
                <a href="home.php"><button class=" btn btn-warning text-danger log"> <span><i
                                class="fa-solid fa-right-from-bracket ms-1"></i></span>Log Out </button></a>


            </div>


        </div>
    </div>

    <!-- <div class="container-fluid"> -->
    <div class="container-fluid ">
        <div class="row   d-flex ">
            <div class="col-lg-3 min-vh-100 dbody mt-5">
                <aside id="sidebar ">
                    <ul class="sidebar-nav list-unstyled p-0 ms-3">
                        <li class="sidebar-header text-white mt-2 ">
                            MAIN CATEGORY
                        </li>
                        <li class="sidebar-item mt-3">
                            <div class="col-lg-8 side py-2">
                                <a href="panel.php" class="sidebar-link text-decoration-none">
                                    <i class="fa-solid fa-gauge text-white me-2"></i>
                                    <span class="text-white ">Dashboard</span>


                                </a>
                            </div>
                        </li>
                        <li class="sidebar-header text-white mt-3 ">
                            APPEARANCES
                        </li>













                        <li class="sidebar-item mt-3 ">
                            <div class="col-lg-8 side py-2  ">
                                <a href="#" class="sidebar-link collapsed has-dropdown text-decoration-none "
                                    data-bs-toggle="collapse" data-bs-target="#student" aria-expanded="false"
                                    aria-controls="student">
                                    <i class="fa-solid fa-clipboard text-white me-2"></i>
                                    <span class=" text-white">Student Classes</span>
                                </a>
                            </div>
                            <ul id="student" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                                <div class="col-lg-8 ">
                                    <li class="sidebar-item mt-2 ms-2 side2  py-2">
                                        <a href="create-class.php"
                                            class="sidebar-link text-decoration-none text-white ">
                                            <i class="fa-solid fa-chalkboard-user me-2"></i>

                                            Create Class</a>
                                    </li>

                                    <li class="sidebar-item mt-2 ms-2 side2 py-2">
                                        <a href="manage-class.php"
                                            class="sidebar-link  text-decoration-none text-white">

                                            <i class="fa-solid fa-chalkboard me-2"></i>

                                            manage Classes </a>
                                    </li>
                                </div>
                            </ul>

                        </li>

                        <li class="sidebar-item mt-3">
                            <div class="col-lg-8 side py-2">
                                <a href="#" class="sidebar-link collapsed has-dropdown text-decoration-none"
                                    data-bs-toggle="collapse" data-bs-target="#subjects" aria-expanded="false"
                                    aria-controls="subjects">
                                    <i class="fa-solid fa-clipboard text-white me-2 mt-2"></i>
                                    <span class=" text-white">Subjects</span>
                                </a>
                            </div>
                            <ul id="subjects" class="sidebar-dropdown list-unstyled collapse "
                                data-bs-parent="#sidebar">
                                <div class="col-lg-8">
                                    <li class="sidebar-item mt-2 ms-2 side2 py-2">
                                        <a href="create-subject.php"
                                            class="sidebar-link text-decoration-none text-white ">
                                            <i class="fa-solid fa-book me-2"></i>

                                            Create subject</a>
                                    </li>
                                    <li class="sidebar-item mt-2 ms-2 side2 menu2 py-2">
                                        <a href="manage-subject.php"
                                            class="sidebar-link  text-decoration-none text-white">
                                            <i class="fa-solid fa-rectangle-list me-2"></i>

                                            manage subjects</a>
                                    </li>
                                </div>
                            </ul>

                        </li>



                        <li class="sidebar-item mt-3">
                            <div class="col-lg-8 side py-2">
                                <a href="#" class="sidebar-link collapsed has-dropdown text-decoration-none"
                                    data-bs-toggle="collapse" data-bs-target="#students" aria-expanded="false"
                                    aria-controls="students">
                                    <i class="fa-solid fa-user text-white me-2 mt-2"></i>
                                    <span class=" text-white">Students</span>
                                </a>
                            </div>
                            <ul id="students" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                                <div class="col-lg-8">
                                    <li class="sidebar-item mt-2 ms-2 side2 py-2">
                                        <a href="add-student.php" class="sidebar-link text-decoration-none text-white ">
                                            <i class="fa-solid fa-person me-2"></i>

                                            Add Student</a>
                                    </li>
                                    <li class="sidebar-item mt-2 ms-2 side2 py-2">
                                        <a href="manage-student.php"
                                            class="sidebar-link  text-decoration-none text-white">
                                            <i class="fa-solid fa-users-line me-2"></i>

                                            Manage Students</a>
                                    </li>
                                </div>

                            </ul>

                        </li>



                        <li class="sidebar-item mt-3">
                            <div class="col-lg-8 side py-2">
                                <a href="#" class="sidebar-link collapsed has-dropdown text-decoration-none"
                                    data-bs-toggle="collapse" data-bs-target="#results" aria-expanded="false"
                                    aria-controls="results">
                                    <i class="fa-solid fa-square-poll-vertical  text-white me-2 mt-2"></i>
                                    <span class=" text-white">Results</span>
                                </a>
                            </div>
                            <ul id="results" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                                <div class="col-lg-8">
                                    <li class="sidebar-item mt-2 ms-2 side2 py-2">
                                        <a href="add-result.php" class="sidebar-link text-decoration-none text-white ">
                                            <i class="fa-solid fa-plus me-2"></i>

                                            Add Result</a>
                                    </li>
                                    <li class="sidebar-item mt-2 ms-2 side2 py-2">
                                        <a href="manage-result.php"
                                            class="sidebar-link  text-decoration-none text-white">
                                            <i class="fa-solid fa-bars-progress me-2"></i>

                                            Manage Results</a>
                                    </li>
                                </div>
                            </ul>

                        </li>








                        <li class="sidebar-item mt-3">
                            <div class="col-lg-8  menu side last py-2">
                                <a href="change-password.php" class="sidebar-link text-decoration-none text-white">
                                    <i class="fa-solid fa-lock me-2 mt-2"></i>
                                    Admin Change Password
                                </a>
                            </div>
                        </li>






                    </ul>
                </aside>






            </div>



        </div>
    </div>
    </div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>