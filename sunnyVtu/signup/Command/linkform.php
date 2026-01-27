<?php
//include($_SERVER["DOCUMENT_ROOT"]."Sunnyform.php");
   //if($_SERVER["REQUEST_METHOD"] ==="POST"){
  //  if(isset($_POST["submit"])){
       $email =htmlspecialchars(trim($_POST['email1']))?? "";
       $fnmae =htmlspecialchars(trim($_POST['fname2']))?? '';
       $phone =htmlspecialchars(trim($_POST['phone3']))?? '';
       $refer =htmlspecialchars(trim($_POST['refer4']))?? '';
       $username =htmlspecialchars(trim($_POST['user5']))?? '';
       $password3 =md5($_POST['pass6'])?? '';
       include("Sunnyform.php");
       echo $newVtu->registration($email, $fname, $phone, $refer, $username, $password3);
  //  }
  // }



?>