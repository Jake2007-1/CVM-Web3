<?php
    require_once("action/CommonAction.php");
    require_once("action/DAO/StatsDAO.php");

    class IndexAction extends CommonAction {

        public function __construct() {
            parent::__construct(CommonAction::$VISIBILITY_PUBLIC);
        }

        protected function executeAction() {

            $errorMessage = "";
            $successMessage = "";

    
            
            
            
            if(!empty($_POST["name"])){

                    if(empty($_SESSION["inscrit"])){
                        StatsDAO::save($_POST["name"], $_POST["type"] ); 
                        $_SESSION["inscrit"] = true;
                        $successMessage = "Inscription fait avec succès!";
                    }
                    else{
                        $errorMessage = "Vous vous êtes déja inscrit";
                    }
                }
            
            
            return compact( "successMessage", "errorMessage");
        }
    }