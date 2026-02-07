<?php 
session_start();
require_once "connection.php";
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
               <div class="card">
                <div class="card-body">
                    <h3>User List</h3>
                    <div class="table-responsive">
                        <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>
      <th>Edit</th>
      <th>Delete</th>
    </tr>
  </thead>
  <tbody>
    <?php 
     $query = "select * from register";
     $result = mysqli_query($con,$query);
     while($row = mysqli_fetch_assoc($result)){
    ?>
    <tr>
      <th scope="row"><?php echo $row["id"] ?></th>
      <td><?php echo $row["name"] ?></td>
      <td><?php echo $row["email"] ?></td>
      <td><?php echo $row["password"] ?></td>
      <td><a href="#" class="btn btn-info">Edit</a></td>
      <td><a href="#" class="btn btn-danger">Delete</a></td>
    </tr>
    <?php 
     }
    ?>
  </tbody>
</table>
                    </div>
                </div>
               </div>
            </div>
        </div>
    </div>
 <?php 
       require_once "linkjs.php";
    ?>
</body>
</html>