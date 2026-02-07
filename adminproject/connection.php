<?php 

$host_name = "localhost";
$user_name = "root";
$password = "";
$dbname = "myproject";

$con = new mysqli($host_name, $user_name, $password, $dbname);

if($con->error){
  echo "Error".$con->error;
}



?>