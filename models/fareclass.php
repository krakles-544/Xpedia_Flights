<?php
require_once("db.php");

class fareclass extends db {

    // Add a new fare class
    function addFareClass($id, $code, $description, $price){
        $sql = "CALL AddFareClass('{$id}', '{$code}', '{$description}', '{$price}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Fare class added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete a fare class
    function deleteFareClass($id){
        $sql = "CALL DeleteFareClass('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Fare class deleted successfully"];
    }

    // Get all fare classes
    function getAllFareClasses(){
        $sql = "CALL GetAllFareClasses()";
        return $this->getJSON($sql);
    }

    // Get fare class by ID
    function getFareClassById($id){
        $sql = "CALL GetFareClassById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update fare class
    function updateFareClass($id, $code, $description, $price){
        $sql = "CALL UpdateFareClass('{$id}', '{$code}', '{$description}', '{$price}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Fare class updated successfully"];
    }
}
?>
