<?php
require_once("db.php");

class traveler extends db {

    // Add a new traveler
    function addTraveler($id, $uid, $firstName, $lastName, $DOB, $passport){
        $sql = "CALL AddTraveler('{$id}', '{$uid}', '{$firstName}', '{$lastName}', '{$DOB}', '{$passport}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Traveler added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete traveler
    function deleteTraveler($id){
        $sql = "CALL DeleteTraveler('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Traveler deleted successfully"];
    }

    // Get all travelers
    function getAllTravelers(){
        $sql = "CALL GetAllTravelers()";
        return $this->getJSON($sql);
    }

    // Get one traveler by ID
    function getTravelerById($id){
        $sql = "CALL GetTravelerById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update traveler
    function updateTraveler($id, $uid, $firstName, $lastName, $DOB, $passport){
        $sql = "CALL UpdateTraveler('{$id}', '{$uid}', '{$firstName}', '{$lastName}', '{$DOB}', '{$passport}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Traveler updated successfully"];
    }
}
?>
