<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/booking.php");

$booking = new booking();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['booking_id'] ?? '';
        $userid = $_POST['user_id'] ?? '';
        $bookingref = $_POST['booking_reference'] ?? '';
        $price = $_POST['total_amount'] ?? '';
        $status = $_POST['status'] ?? '';
        $date = $_POST['created_at'] ?? '';
        echo json_encode($booking->addBooking($id, $userid, $bookingref, $price, $status, $date));
        break;

    case "delete":
        $id = $_POST['booking_id'];
        echo json_encode($booking->deleteBooking($id));
        break;

    case "getall":
        echo $booking->getAllBookings();
        break;

    case "getone":
        $id = $_GET['booking_id'];
        echo $booking->getBookingById($id);
        break;

    case "update":
        $id = $_POST['booking_id'] ?? '';
        $userid = $_POST['user_id'] ?? '';
        $bookingref = $_POST['booking_reference'] ?? '';
        $price = $_POST['total_amount'] ?? '';
        $status = $_POST['status'] ?? '';
        $date = $_POST['created_at'] ?? '';
        echo json_encode($booking->updateBooking($id, $userid, $bookingref, $price, $status, $date));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
