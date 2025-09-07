<?php
require_once("db.php");

class bookingitem extends db {

    // Add a new booking item
    function addBookingItem($itemid, $bookingid, $flightid, $price, $status){
        $sql = "CALL AddBookingItem('{$itemid}', '{$bookingid}', '{$flightid}', '{$price}', '{$status}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Booking item added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete a booking item
    function deleteBookingItem($itemid){
        $sql = "CALL DeleteBookingItem('{$itemid}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Booking item deleted successfully"];
    }

    // Get all booking items
    function getAllBookingItems(){
        $sql = "CALL GetAllBookingItems()";
        return $this->getJSON($sql);
    }

    // Get booking item by ID
    function getBookingItemById($itemid){
        $sql = "CALL GetBookingItemById('{$itemid}')";
        return $this->getJSON($sql);
    }

    // Update a booking item
    function updateBookingItem($itemid, $bookingid, $flightid, $price, $status){
        $sql = "CALL UpdateBookingItem('{$itemid}', '{$bookingid}', '{$flightid}', '{$price}', '{$status}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Booking item updated successfully"];
    }
}
?>
