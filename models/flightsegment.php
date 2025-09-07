<?php
require_once("db.php");

class flightsegment extends db {

    // Add a new flight segment
    function addFlightSegment($id, $flight, $origin, $destination, $departure, $arrival){
        $sql = "CALL AddFlightSegment('{$id}', '{$flight}', '{$origin}', '{$destination}', '{$departure}', '{$arrival}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Flight segment added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete a flight segment
    function deleteFlightSegment($id){
        $sql = "CALL DeleteFlightSegment('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Flight segment deleted successfully"];
    }

    // Get all flight segments
    function getAllFlightSegments(){
        $sql = "CALL GetAllFlightSegments()";
        return $this->getJSON($sql);
    }

    // Get flight segment by ID
    function getFlightSegmentById($id){
        $sql = "CALL GetFlightSegmentById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update flight segment
    function updateFlightSegment($id, $flight, $origin, $destination, $departure, $arrival){
        $sql = "CALL UpdateFlightSegment('{$id}', '{$flight}', '{$origin}', '{$destination}', '{$departure}', '{$arrival}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Flight segment updated successfully"];
    }
}
?>
