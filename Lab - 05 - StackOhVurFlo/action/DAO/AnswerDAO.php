<?php
    require_once("action/DAO/Connection.php");
    class AnswerDAO {
        public static function getAnswers() {
            $result = null;

            $connection = Connection::getConnection();
            
            $statement = $connection->prepare("SELECT author, answer FROM stack_answers");
            $statement->execute();

            $result = $statement->fetchAll();

            return $result;
        }

        public static function addAnswer($author, $answer) {
            $connection = Connection::getConnection();
            $statement = $connection->prepare("INSERT INTO stack_answers (author, answer) VALUES (?,?)");
            $statement->execute([$author, $answer]); 
        }

    }