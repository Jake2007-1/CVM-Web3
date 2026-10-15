<?php
    require_once("action/CommonAction.php");
    require_once("action/DAO/AnswerDAO.php");

    class IndexAction extends CommonAction {

        public function __construct() {
            parent::__construct(CommonAction::$VISIBILITY_PUBLIC);
        }

        protected function executeAction() {

            $answers = null;

            if (!empty($_POST["response"]) && !empty($_POST["author"])) {
                AnswerDAO::addAnswer($_POST["author"], $_POST["response"]);
                header("location: index.php");
                exit;
            }
            $answers = AnswerDAO::getAnswers();

            return compact("answers");
        }
    }