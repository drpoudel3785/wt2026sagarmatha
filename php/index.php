<?php
echo "<!DOCTYPE html>";
echo "<html lang=\"en\">";
echo "<head>";
   echo "<meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>LEarning PHP</title>
</head>
<body>";
require_once('header.php');
if(isset($_GET['page']))
{
    $page=$_GET['page'];
    if(!empty($page)){
    echo "You click on ". $page;
}
}

include_once('footer.php');
    
echo "<h1>Hello World</h1>";
echo "<br>";


echo "<br>";
date_default_timezone_set("Asia/Kathmandu");
echo "today is".date('Y-m-d h:i:s');
echo "<br>";
$name = "Rohit";
    $age = 40;
    $salary = 75000.50;

    echo "Name: " . $name;
    echo "<br>Age: " . $age;
    echo "<br>Salary: " . $salary;
    echo "<br>";
    //to unallocate the memory we use unset() php function
   // unset($name, $age);
    echo "Name: " . $name;
    //defining the constant
    define("COLLEGE", "Sagarmatha College");
    echo COLLEGE;
    const PI = 3.14159;
    $radius = 5;
    $area = PI * $radius * $radius;
    echo "Area of Circle: " . $area;
echo "<hr>";
echo "<pre>";

    var_dump($age);

    echo "</pre>";


require_once('footer.php');
require_once('footer.php');
echo "  
</body>
</html>";
?>
