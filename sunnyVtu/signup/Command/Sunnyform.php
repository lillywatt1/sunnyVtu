<?php
include("sunnyVtu/DataBase/sunnyconnector.php");
 class Sunnyform{
    public function registration($email, $fname, $phone, $refer, $username, $password3){
        try{
            global $con1;
            if($email =="" || $fname =="" || $phone =="" || $refer =="" || $username =="" || $password3)
              return "fied can not empty";

           else{
            include("sunnyVtu/DataBase/sunnyconnector.php");
            $reg=$con1->prepare("SELECT * FROM sunnyvtuapp WHERE email=:em");
            $reg->bindParam('em',$email,PDO::PARAM_STR);
            $reg->execute();
            if($reg->rowCount() > 0 ){
                return "EMAIL ALREADY EXISIT";
            }
            else{
                $reg = $con1->prepare("INSERT INTO sunnyvtuapp(
                email,fullname,phonetel,refercode,username,password2) 
                VALUES (:em,:fn,:pn,:rf,:un,:pd)");
                $reg->bindParam(':em',$email,PDO::PARAM_STR);
                $reg->bindParam(':fn',$fname,PDO::PARAM_STR);
                $reg->bindParam(':pn',$phone,PDO::PARAM_STR);
                $reg->bindParam(':rf',$refer,PDO::PARAM_STR);
                $reg->bindParam(':un',$username,PDO::PARAM_STR);
                $reg->bindParam('pd',$password3,PDO::PARAM_STR);
                $reg->execute();
                return " registration succeful";
            }
           }

        }
        catch(Exception $k){
            return "Error".$k->getMessage();

        }

    }
 }

 $newVtu = new Sunnyform();
   /* $email =htmlspecialchars(trim($_POST['email1']));
    $fnmae =htmlspecialchars(trim($_POST['fname2']));
    $phone =htmlspecialchars(trim($_POST['phone3']));
    $refer =htmlspecialchars(trim($_POST['refer4']));
    $username =htmlspecialchars(trim($_POST['user5']));
    $password3 =md5($_POST['pass6']);

    include('DataBase/Command/sunnyconnector.php');

    try{
        if($email =="" || $fname =="" || $phone =="" || $refer =="" || $username =="" || $password3)
           echo "fied can not empty";
        
        else{
            include('DataBase/Command/sunnyconnector.php');
            $reg=$con1->prepare("SELECT * FROM sunnyvtuapp WHERE email=:em");
            $reg->bindParam('em',$email,PDO::PARAM_STR);
            $reg->execute();
            if($reg->rowCount() > 0 ){
                echo "EMAIL ALREADY EXISIT";
            }
            else {
                $reg = $con1->prepare("INSERT INTO sunnyvtuapp(email,fullname,phonetel,refercode,username,password2) VALUES (:em,:fn,:pn,:rf,:un,:pd)");
                $reg->bindParam(':em',$email,PDO::PARAM_STR);
                $reg->bindParam(':fn',$fname,PDO::PARAM_STR);
                $reg->bindParam(':pn',$phone,PDO::PARAM_STR);
                $reg->bindParam(':rf',$refer,PDO::PARAM_STR);
                $reg->bindParam(':un',$username,PDO::PARAM_STR);
                $reg->bindParam('pd',$password3,PDO::PARAM_STR);
                $reg->execute();
                echo" registration succeful";
            }

        }
    }
    catch(PDOException $p){
        echo $p->getMessage();
    }*/
?>