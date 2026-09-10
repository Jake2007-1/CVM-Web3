<?php
    
    class StatsDAO {
        
        public static function save($name, $roomType){
            file_put_contents("data/data.txt", $name . ";" . $roomType . ";\n", FILE_APPEND);
        }

        public static function count(){
            $ligne = explode("\n",file_get_contents("data/data.txt"));
            $cpt = 0;
            foreach($ligne as $l){
                $cpt++;
            }
            
            return $cpt;
        }

        public static function countPerRoomType(){
            $data = [];
            $data["Simple"] = 0; 
            $data["Double"] = 0; 
            $data["Suite"] = 0; 

            $ligne = explode("\n",file_get_contents("data/data.txt"));

            foreach($ligne as $l){
                $list = explode(";", $l);
                $data[$list[1]]++;
            }
            return $data;
        }

    }