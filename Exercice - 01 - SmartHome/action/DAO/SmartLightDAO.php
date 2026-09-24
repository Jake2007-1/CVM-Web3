<?php
    require_once("action/DAO/Connection.php");
    
    class SmartLightDAO {
        

        public static function getLightsStatus() {
            $ligths = null;

            $connection = Connection::getConnection();

            $statement = $connection->prepare("SELECT * FROM lights");
            $statement->execute();

            $ligths = $statement->fetchAll();
            return $ligths;
        }

    }