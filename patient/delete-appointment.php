<?php

    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
            header("location: ../login.php"); exit();
        }

    }else{
        header("location: ../login.php"); exit();
    }
    
    
    if($_GET){
        //import database
        include("../connection.php");
        $id=$_GET["id"];
        //$result001= $database->query("select * from schedule where scheduleid=$id;");
        //$email=($result001->fetch_assoc())["docemail"];
        // delete only an appointment that belongs to the logged-in patient
        $sqlmain= "delete appointment from appointment inner join patient on appointment.pid=patient.pid where appointment.appoid=? and patient.pemail=?";
        $stmt = $database->prepare($sqlmain);
        $stmt->bind_param("is",$id,$_SESSION["user"]);
        $stmt->execute();
        //$sql= $database->query("delete from doctor where docemail='$email';");
        //print_r($email);
        header("location: appointment.php");
    }


?>