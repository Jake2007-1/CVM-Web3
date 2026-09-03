<?php
    session_start();

    function execute(){
        session_destroy();
        session_start();
        $isLoggedIn = $_SESSION["estConnecte"] ?? false;
        
        return compact("isLoggedIn");
    }
?>