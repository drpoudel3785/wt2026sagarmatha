<?php
session_start();
?>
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
            <input type="text" name="username" value="<?php if(isset($_COOKIE['username'])){echo $_COOKIE['username'];}?>"><br>
            <input type="password" name="password" value="<?php if(isset($_COOKIE['password'])){echo $_COOKIE['password'];}?>"><br>
            <input type="checkbox" name="rem" value="1">Remember<br>
            <input type="submit" name="sumbit" value="Login">
        </fieldset>
</form>
<?php
if($_SERVER['REQUEST_METHOD']=='POST')
    {
        $uname=$_POST['username'];
        $upass=$_POST['password'];
        $rem=$_POST['rem'];
        if($rem==1){
            setcookie("username",$uname,time()+3600*24*7,"/");
            setcookie("password",$upass,time()+3600*24*7,"/");
        }

        if($uname=="admin" && $upass=="123456"){
            //to reister the session
            $_SESSION['username']=$uname;
             $_SESSION['password']=$upass;
              $_SESSION['accesstime']=date('YmdhisaUv');
            header("Location: allusers.php");
        }
        else{
            echo "Something Wrong";
        }
    }
?>

    
</body>
</html>