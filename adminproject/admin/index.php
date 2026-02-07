<?php 
session_start();
if(!$_SESSION["admin"]){
    echo "<script>alert('admin not allow without Login')</script>";
    echo "<script>window.location='../login.php'</script>";
}
?>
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
            <div class="col-lg-3">
                <?php 
                 require_once "sidenav.php";
                ?>
            </div>
            <div class="col-lg-9">
                <h1>DashBoard</h1>
            </div>
        </div>
    </div>
 <?php 
       require_once "linkjs.php";
    ?>
</body>
</html>