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
    <div class="container-fluid log">
        <h2 class="text-center pt-5">School Result Management system</h2>
        <div class="col-lg-6 bg-white ms-auto mx-auto rounded-2 mt-5 main">
            <h4 class="text-center pt-4">View Your Result</h4>
            <form action="student-result2.php"  method="post" class="ms-5 mt-5 ">

                <label for="" class="form-label ms-3">Name</label>
                <div class="col-lg-9 ms-3">
                    <input type="text" class="form-control" placeholder="Username" name="fullname">

                </div>
                <div class="col-lg-9 mt-3 ms-3">
                    <label for="" class="form-label ms-1">Rollid</label>

                    <input type="text" class="form-control" placeholder="Password" name="rollid">
                </div>
                <div class="col-lg-4 ms-auto pb-5">
                <button  type="submit" name="submit" class="form-button text-white bg-success border border-0 rounded-1 px-3 py-2 mt-4">View <i
                        class="fa-solid fa-check"></i></button>

               </div>
            </form>

            
        </div>

    </div>

    </div>
    </div>

</body>

</html>