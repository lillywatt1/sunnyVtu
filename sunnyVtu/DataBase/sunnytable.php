<?php
    $host ="localhost";
    $username ="LILLYWATT";
    $password1 ="11995500@aA";
    $db ="sunnyVtu";


    try{
        $lostman ="mysql:host=$host; dbname=$db";
        $lost =new PDO($lostman, $username, $password1);
        $lost->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $vtu ="CREATE TABLE sunnyvtuapp(
        id INT PRIMARY KEY AUTO_INCREMENT,
        email VARCHAR(255),
        fullname VARCHAR(255),
        phonetel VARCHAR(255),
        refercode VARCHAR(255),
        username VARCHAR(255),
        password2 VARCHAR(255)
        )";
        $lost->exec($vtu);
        echo "CREATED SUCCEFULLY";
    }
    catch(PDOException $w){
        echo $w->getMessage();
    }
?>    