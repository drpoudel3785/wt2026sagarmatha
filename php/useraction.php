<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Action</title>
</head>
<body>
    <?php
    if(isset($_GET['id'])){
        $id=$_GET['id'];
        $action=$_GET['action'];
        if($action=='delete'){
            $sql="DELETE from user WHERE id=$id";
            include("connection.php");
            $qry=mysqli_query($conn, $sql) or die(mysqli_error($conn));
            if($qry){
                header("Location: allusers.php");
            }
            else{
                echo "Something Wrong";
            }
        }

    }
    ?>
    
</body>
</html>