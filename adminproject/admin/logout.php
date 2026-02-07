<?php 

session_start();

$logout = session_destroy();
if ($logout) {
     echo "<script>alert('User Logout')</script>";
    echo "<script>window.location='../login.php'</script>";
}


?>