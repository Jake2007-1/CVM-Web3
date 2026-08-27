<?php
    
function execute() {
    $showError = false;
    $version = 1.0;

    if(!empty($_POST["champCourriel"]) ){
        if ($_POST["champCourriel"] == "test@test.com" && $_POST["champMotDePasse"] == "test"){
            header("location: prive.php");
            exit;
        }
        else{
            $showError = true;
        }
    }

    // return [
    //     "showError" => $showError,
    //     "version" => $version,

    // ];
    return compact("showError", "version");
}