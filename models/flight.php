<?php
require_once("db.php");

class flight extends db {

    // Add a new flight
    function addFlight($id, $airline, $flight, $cabin, $price){
        $sql = "CALL AddFlight('{$id}', '{$airline}', '{$flight}', '{$cabin}', '{$price}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Flight added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete a flight
    function deleteFlight($id){
        $sql = "CALL DeleteFlight('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Flight deleted successfully"];
    }

    // Get all flights
    function getAllFlights(){
        $sql = "CALL GetAllFlights()";
        return $this->getJSON($sql);
    }

    // Get flight by ID
    function getFlightById($id){
        $sql = "CALL GetFlightById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update flight
    function updateFlight($id, $airline, $flight, $cabin, $price){
        $sql = "CALL UpdateFlight('{$id}', '{$airline}', '{$flight}', '{$cabin}', '{$price}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Flight updated successfully"];
    }
}
?>
