<?php

    $fruits = ["Apple", "Mango", "Orange", "Banana"];
    echo $fruits[0];
    echo "<br>";
    echo "printing all elements at once";
    for($i=0;$i<=2;$i++){
        echo $fruits[$i]. " ";
    }
    echo "<br>";
    echo "printing all elements at once";
    for($i=0;$i<=count($fruits);$i++){
        echo $fruits[$i]. " ";
    }

    echo "<br>";
    foreach($fruits as $f){
        echo $f. " ";
    }

    echo "<br>";
        $student = [
        "name" => "Ram",
        "roll" => 101,
        "address" => "Kathmandu"
    ];

    echo $student["name"];
    echo "<br>";
    echo $student["address"];
    echo "<br>";

    foreach($student as $k=>$v){
        echo  $k. "  = ". $v. "<br>";
    }

    ?>