<?php
    
    function execute(){


        $tab = [];
        $tab[] = "James Bond";
        $tab[] = "Ethan Hunt";
        $tab[] = "Json Bourne";

        return compact("tab"); //$fata["tab"]
    }