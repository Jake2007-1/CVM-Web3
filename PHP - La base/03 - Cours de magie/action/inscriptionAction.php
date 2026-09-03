<?php
    
    function execute() {
        $counter = file_get_contents("counter.txt");

        if (!empty($_POST["name"])) {
            $inscription = [
                "nom" => $_POST["name"],
                "cours" => $_POST["course"],
                "msg" => $_POST["message"]
            ];

            $json = json_encode($inscription);
            // $tableau = json_decode($json);

            file_put_contents("inscriptions.txt", $json . "\n", FILE_APPEND);
        }

        return compact("counter");
    }