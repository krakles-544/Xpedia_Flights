<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/seat.php");

$seat = new seat();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['seat_id'] ?? '';
        $flight = $_POST['flight_segment_id'] ?? '';
        $Tid = $_POST['traveler_id'] ?? '';
        $number = $_POST['seat_number'] ?? '';
        $sc = $_POST['seat_class'] ?? '';        
        echo json_encode($seat->addSeat($id, $flight, $Tid, $number, $sc));
        break;

    case "delete":
        $id = $_POST['seat'];
        echo json_encode($seat->deleteSeat($id));
        break;

    case "getall":
        echo $seat->getAllSeats();
        break;

    case "getone":
        $id = $_GET['seat'];
        echo $seat->getSeatById($id);
        break;

    case "update":
        $id = $_POST['seat_id'] ?? '';
        $flight = $_POST['flight_segment_id'] ?? '';
        $Tid = $_POST['traveler_id'] ?? '';
        $number = $_POST['seat_number'] ?? '';
        $sc = $_POST['seat_class'] ?? '';
        echo json_encode($seat->updateSeat($id, $flight, $Tid, $number, $sc));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
