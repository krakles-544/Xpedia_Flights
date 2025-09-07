<?php
require_once("db.php");

class airport extends db {

    // Add a new airport
    function addAirport($id, $code, $name, $cityid){
        $sql = "CALL AddAirport('{$id}', '{$code}', '{$name}', '{$cityid}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Airport added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete an airport
    function deleteAirport($id){
        $sql = "CALL DeleteAirport('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Airport deleted successfully"];
    }

    // Get all airports
    function getAllAirports(){
        $sql = "CALL GetAllAirports()";
        return $this->getJSON($sql);
    }

    // Get a single airport
    function getAirportById($id){
        $sql = "CALL GetAirportById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update an airport
    function updateAirport($id, $code, $name, $cityid){
        $sql = "CALL UpdateAirport('{$id}', '{$code}', '{$name}', '{$cityid}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Airport updated successfully"];
    }
}
?>
