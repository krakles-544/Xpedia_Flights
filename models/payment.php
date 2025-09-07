<?php
require_once("db.php");

class payment extends db {

    // Add a new payment
    function addPayment($id, $booking, $amount, $currency, $status, $date){
        $sql = "CALL AddPayment('{$id}', '{$booking}', '{$amount}', '{$currency}', '{$status}', '{$date}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"Payment added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete a payment
    function deletePayment($id){
        $sql = "CALL DeletePayment('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Payment deleted successfully"];
    }

    // Get all payments
    function getAllPayments(){
        $sql = "CALL GetAllPayments()";
        return $this->getJSON($sql);
    }

    // Get payment by ID
    function getPaymentById($id){
        $sql = "CALL GetPaymentById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update payment
    function updatePayment($id, $booking, $amount, $currency, $status, $date){
        $sql = "CALL UpdatePayment('{$id}', '{$booking}', '{$amount}', '{$currency}', '{$status}', '{$date}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Payment updated successfully"];
    }
}
?>
