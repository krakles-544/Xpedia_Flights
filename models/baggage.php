<?php
require_once("db.php");

class baggage extends db {

    // Add new baggage
    function addBaggage($id, $bid, $pieces, $weight){
        $sql = "CALL AddBaggage('{$id}', '{$bid}', '{$pieces}', '{$weight}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Baggage added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete baggage
    function deleteBaggage($id){
        $sql = "CALL DeleteBaggage('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Baggage deleted successfully"];
    }

    // Get all baggage
    function getAllBaggage(){
        $sql = "CALL GetAllBaggage()";
        return $this->getJSON($sql);
    }

    // Get single baggage
    function getBaggageById($id){
        $sql = "CALL GetBaggageById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update baggage
    function updateBaggage($id, $bid, $pieces, $weight){
        $sql = "CALL UpdateBaggage('{$id}', '{$bid}', '{$pieces}', '{$weight}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Baggage updated successfully"];
    }
}
?>
