<?php
    $host ="localhost";
    $username ="LILLYWATT";
    $password1 ="11995500@aA";
    $db ="sunnyVtu";

    try{
        $con ="mysql:host=$host; dbname=$db";
        $con1 =new PDO($con, $username, $password1);
        $con1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    catch(PDOException $q){
        echo $q->getMessage();
    }

?>