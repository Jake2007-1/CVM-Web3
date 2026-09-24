<?php
    require_once("action/CommonAction.php");

    class AjaxAction extends CommonAction {

        public function __construct() {
            parent::__construct(CommonAction::$VISIBILITY_PUBLIC);
        }

        protected function executeAction() {
            $result = json_decode(file_get_contents("http://ip-api.com/json/" . $_POST["ip"]));

            return compact("result");
        }
    }