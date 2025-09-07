<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/flight.php");

$flight = new flight();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['flight_id'] ?? '';
        $airline = $_POST['airline_id'] ?? '';
        $flight = $_POST['flight_number'] ?? '';
        $cabin = $_POST['cabin_class'] ?? '';
        $price = $_POST['base_price'] ?? '';
        echo json_encode($flight->addFlight($id, $airline, $flight, $cabin, $price));
        break;

    case "delete":
        $id = $_POST['flight_id'];
        echo json_encode($flight->deleteFlight($id));
        break;

    case "getall":
        echo $flight->getAllFlights();
        break;

    case "getone":
        $id = $_GET['flight_id'];
        echo $flight->getFlightById($id);
        break;

    case "update":
        $id = $_POST['flight_id'] ?? '';
        $airline = $_POST['airline_id'] ?? '';
        $flight = $_POST['flight_number'] ?? '';
        $cabin = $_POST['cabin_class'] ?? '';
        $price = $_POST['base_price'] ?? '';
        echo json_encode($flight->updateFlight($id, $airline, $flight, $cabin, $price));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
