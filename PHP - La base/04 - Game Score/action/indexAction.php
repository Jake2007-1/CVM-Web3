<?php
    
    function execute(){
        $fichier = file_get_contents("data/results.txt");
        
        if (!empty($_POST["pointage"])) {
            $resultat = date("Y-m-d H:i:s", time()) . " - " . $_POST["pointage"]/1000 . " secondes";
          
            file_put_contents("data/results.txt", $resultat . "\n", FILE_APPEND);
        }
        return compact("fichier");
    }