<?php
    session_start();
   
    function execute(){


        if(!isset($_SESSION["postList"])){
            $_SESSION["postList"] = array();
        }
        if(!empty($_GET["texte"]) && !empty($_GET["x"] && !empty($_GET["y"]))){
            $temp = array();

            array_push($temp, $_GET["texte"], $_GET["x"], $_GET["y"]); 
            array_push($_SESSION["postList"], $temp); 
            header("location:index.php");
            exit();
        }
        $tab = $_SESSION["postList"];

        
        return compact("tab");
    }
?>