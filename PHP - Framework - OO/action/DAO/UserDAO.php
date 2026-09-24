<?php
    require_once("action/DAO/Connection.php");
    
    // stateless = sans état
    class UserDAO {

        public static function authenticate($username, $password) {
            $user = null;

            // Connexion à la BD
            $connection = Connection::getConnection();

            // Énoncé/statement
            // Attention au SQL injection, donc mettre des ? quand on veut injecter des valeurs/variabless
            $statement = $connection->prepare("SELECT * FROM users WHERE username = ?");
            $statement->bindParam(1, $username);
            //$statement->bindParam(2, $asafd);
            $statement->execute(); 

            // Va chercher la ligne (fetch), assigne dans $row, puis évalue si $row est null ou pas
            if ($row = $statement->fetch()) {
                if (password_verify($password, $row["password"])) {
                    $user = [
                        "id" => $row["id"],
                        "username" => $row["username"],
                        "first_name" => $row["first_name"],
                        "visibility" => $row["visibility"],
                    ];
                }
            }

            // while ($row = $statement->fetch()) {
            //  passe ligne par ligne
            // }

            // $rows = $statement->fetchAll(); // Retourne un tableau avec toutes les lignes

            return $user;
        }

        public static function updatePassword($id, $oldPassword, $newPassword) {
            $connection = Connection::getConnection();
            
        }

        // ex: createUser, changeProfile, updatePassword, destroyUser, ...
    }