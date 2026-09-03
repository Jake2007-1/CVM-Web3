<?php
    function execute(){
         $fichier = file_get_contents("data/results.txt");
         $lines = explode("\n", $fichier);

         return compact("lines");

    }
?>