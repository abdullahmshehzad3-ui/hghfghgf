<?php 

require_once "connection.php";

if(isset($_POST["user_btn"])){

  $user_name = $_POST["user_name"];
  $user_email = $_POST["user_email"];
  $user_password = $_POST["user_password"];
  
  $query = "insert into register(name,email,password) values('$user_name','$user_email','$user_password')"; 

  $result = mysqli_query($con, $query);
  if($result){
    echo "<script>alert('Sign Up Now')</script>";
    echo "<script>window.location='signup.php'</script>";
  }
  else{
    echo "<script>alert('Error')</script>";
    echo "<script>window.location='signup.php'</script>";
  }



}




?>