<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/payment.php");

$payment = new payment();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['payment_id'] ?? '';
        $booking = $_POST['booking_id'] ?? '';
        $amount = $_POST['amount'] ?? ''; 
        $currency = $_POST['currency'] ?? '';
        $status = $_POST['status'] ?? '';
        $date = $_POST['paid_at'] ?? '';
        echo json_encode($payment->addPayment($id, $booking, $amount, $currency, $status, $date));
        break;

    case "delete":
        $id = $_POST['payment_id'];
        echo json_encode($payment->deletePayment($id));
        break;

    case "getall":
        echo $payment->getAllPayments();
        break;

    case "getone":
        $id = $_GET['payment_id'];
        echo $payment->getPaymentById($id);
        break;

    case "update":
        $id = $_POST['payment_id'] ?? '';
        $booking = $_POST['booking_id'] ?? '';
        $amount = $_POST['amount'] ?? '';
        $currency = $_POST['currency'] ?? '';
        $status = $_POST['status'] ?? '';
        $date = $_POST['paid_at'] ?? '';
        echo json_encode($payment->updatePayment($id, $booking, $amount, $currency, $status, $date));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
