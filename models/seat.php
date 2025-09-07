<?php
require_once("db.php");

class seat extends db {

    // Add a new seat
    function addSeat($id, $flight, $Tid, $number, $sc){
        $sql = "CALL AddSeat('{$id}', '{$flight}', '{$Tid}', '{$number}', '{$sc}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Seat added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete a seat
    function deleteSeat($id){
        $sql = "CALL DeleteSeat('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Seat deleted successfully"];
    }

    // Get all seats
    function getAllSeats(){
        $sql = "CALL GetAllSeats()";
        return $this->getJSON($sql);
    }

    // Get seat by ID
    function getSeatById($id){
        $sql = "CALL GetSeatById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update seat
    function updateSeat($id, $flight, $Tid, $number, $sc){
        $sql = "CALL UpdateSeat('{$id}', '{$flight}', '{$Tid}', '{$number}', '{$sc}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Seat updated successfully"];
    }
}
?>
