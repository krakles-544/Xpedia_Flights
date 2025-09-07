<?php
require_once("db.php");

class airline extends db {

    // Add a new airline
    function addAirline($id, $name, $type){
        $sql = "CALL AddAirline('{$id}', '{$name}', '{$type}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Airline added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete airline
    function deleteAirline($id){
        $sql = "CALL DeleteAirline('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Airline deleted successfully"];
    }

    // Get all airlines
    function getAllAirlines(){
        $sql = "CALL GetAllAirlines()";
        return $this->getJSON($sql);
    }

    // Get single airline
    function getAirlineById($id){
        $sql = "CALL GetAirlineById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update airline
    function updateAirline($id, $name, $type){
        $sql = "CALL UpdateAirline('{$id}', '{$name}', '{$type}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Airline updated successfully"];
    }
}
?>
