<?php
    class UserDAO {
        public static function authenticate($username, $password) {
            $result = null;

            if ($username === "jacob" && $password === "123456") {
                $result = [];
                $result["VISIBILITY"] = 3;
            }

            return $result;
        }
    }