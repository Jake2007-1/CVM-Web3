<?php
    require_once("action/CommonAction.php");
    require_once("action/DAO/ProductDAO.php");

    class ProductAction extends CommonAction {

        public function __construct() {
            parent::__construct(CommonAction::$VISIBILITY_PUBLIC);
        }

        protected function executeAction() {
            $result = ProductDAO::getProducts();
			
            return compact("result");
        }
    }