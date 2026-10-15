<?php
    require_once("action/CommonAction.php");
    require_once("action/DAO/ProductDAO.php");

    class ProductsAddAction extends CommonAction {

        public function __construct() {
            parent::__construct(CommonAction::$VISIBILITY_PUBLIC);
        }

        protected function executeAction() {
            $result = "Ok";
            if(!empty($_POST["nom"])){
                
                ProductDAO::addProducts($_POST["nom"]);
            }
            return compact("result");
        }
    }