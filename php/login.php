<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
</head>
<body>
   <form method="post" name="login">
        <fieldset>
            <legend>User Login</legend>
            <input type="text" name="username"><br>
            <input type="password" name="password"><br>
            <input type="submit" name="sumbit" value="Login">
        </fieldset>
</form>
<?php
if($_SERVER['REQUEST_METHOD']=='POST')
    {
        $uname=$_POST['username'];
        $upass=$_POST['password'];

        if($uname=="admin" && $upass=="123456"){
            header("Location: dashboard.php");
        }
        else{
            echo "Something Wrong";
        }
    }
?>

    
</body>
</html>