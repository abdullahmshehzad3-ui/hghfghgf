<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php 
       require_once "linkcss.php";
    ?>
</head>
<body>
    <?php 
     require_once "header.php";
    ?>

    <div class="container-xxl">
        <div class="row">
            <div class="col-lg-3 mx-auto"></div>
            <div class="col-lg-5 mx-auto">
                <h1 class="text-center my-4">Signup</h1>
                <form action="register.php" method="post">
                 <input type="text" name="user_name" placeholder="Name" class="form-control my-2">
                 <input type="email" name="user_email" placeholder="Email" class="form-control my-2">
                 <input type="password" name="user_password" placeholder="Password" class="form-control my-2">
                 <input type="submit" name="user_btn" value="Sign Up" class="btn btn-outline-primary my-2">
                </form>
            </div>
            <div class="col-lg-3 mx-auto"></div>
        </div>
    </div>


    

 <?php 
       require_once "linkjs.php";
    ?>
</body>
</html>