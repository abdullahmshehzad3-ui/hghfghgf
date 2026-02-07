<?php 
session_start();



if(isset($_POST["user_btn"])){

 $user_email = $_POST["user_email"];
 $user_password = $_POST["user_password"];
if($user_email=="admin@gmail.com" && $user_password== "admin123")
{
  
   header("location:admin");
    $_SESSION["admin"] = $user_email;
}
else {
    echo "Inncorrect Email or Password";
}


}
else {
     echo "<script>alert('Not Allow for this Page')</script>";
    echo "<script>window.location='login.php'</script>";
}



?>