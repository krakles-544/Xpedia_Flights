<?php
require_once("db.php");

class booking extends db {

    // Add a new booking
    function addBooking($id, $userid, $bookingref, $price, $status, $date){
        $sql = "CALL AddBooking('{$id}', '{$userid}', '{$bookingref}', '{$price}', '{$status}', '{$date}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Booking added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete a booking
    function deleteBooking($id){
        $sql = "CALL DeleteBooking('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Booking deleted successfully"];
    }

    // Get all bookings
    function getAllBookings(){
        $sql = "CALL GetAllBookings()";
        return $this->getJSON($sql);
    }

    // Get booking by ID
    function getBookingById($id){
        $sql = "CALL GetBookingById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update a booking
    function updateBooking($id, $userid, $bookingref, $price, $status, $date){
        $sql = "CALL UpdateBooking('{$id}', '{$userid}', '{$bookingref}', '{$price}', '{$status}', '{$date}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Booking updated successfully"];
    }
}
?>
