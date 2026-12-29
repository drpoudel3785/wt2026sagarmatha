<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
</head>
<body>

<?php
//getting form data
if($_SERVER['REQUEST_METHOD']=="POST"){
    $uname=$_POST['username'];
    $upass=md5($_POST['password']);
    $uemail=$_POST['email'];

    include("connection.php");
    $sql="INSERT INTO user(username, password, email)VALUES('$uname', '$upass', '$uemail')";
    $query=mysqli_query($conn, $sql) or die(mysqli_error($conn));
    if($query){
     echo "Record INserted Successfully";
    }
    else{
        echo "Something wrong";
    }
}

?>
<form method="post" name="register" action="" enctype="mulitpart/form/data">
    <fieldset>
        <legend>User Registration</legend>
    <input type="text" name="username" required><br>
    <input type="password" name="password" required><br>
    <input type="email" name="email" required><br>
    <input type="submit" name="submit" value="register">

    </fieldset>
</form>
    
</body>
</html>