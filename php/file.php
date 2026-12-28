<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
</head>
<body>
<form method="post" name="fileupload" action="" enctype="multipart/form-data">
    <input type="file" name="upload">
    <input type="submit" name="submit" value="Upload">
</form>
<?php
if($_SERVER['REQUEST_METHOD']=='POST')
    {
        //getting the files info
        $fname=$_FILES['upload']['name'];
         $ftype=$_FILES['upload']['type'];
          $fsize=$_FILES['upload']['size'];
           $ftmpname=$_FILES['upload']['tmp_name'];
           $mb=($fsize/1024)/1024;
           $ulocation="uploads/".$fname;

//file info
echo "File name= ".$fname . "<br>";
echo "File type= ".$ftype . "<br>";
echo "File Size= ".$fsize . "<br>";
echo "File tmpname= ".$ftmpname . "<br>";

//file restriction
if($ftype=="image/jpeg" || $ftype=="image/jpg" ||$ftype=="image/png" ||$ftype=="image/gif"){
//checking the fie size
    if($mb<=2) {
       if(move_uploaded_file($ftmpname, $ulocation))
        echo "Ulpaded";
    } 
    else{
        echo "file size exceeed";
    }  
}
else{
    echo "file type not match";
}
    }
?>
    
</body>
</html>