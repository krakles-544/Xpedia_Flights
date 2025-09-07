<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/flightsegment.php");

$segment = new flightsegment();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['segment_id'] ?? '';
        $flight = $_POST['flight_id'] ?? '';
        $origin = $_POST['origin_airport_id'] ?? '';
        $destination = $_POST['destination_airport_id'] ?? '';
        $departure = $_POST['departure_time'] ?? '';
        $arrival = $_POST['arrival_time'] ?? '';
        echo json_encode($segment->addFlightSegment($id, $flight, $origin, $destination, $departure, $arrival));
        break;

    case "delete":
        $id = $_POST['segment_id'];
        echo json_encode($segment->deleteFlightSegment($id));
        break;

    case "getall":
        echo $segment->getAllFlightSegments();
        break;

    case "getone":
        $id = $_GET['segment_id'];
        echo $segment->getFlightSegmentById($id);
        break;

    case "update":
        $id = $_POST['segment_id'] ?? '';
        $flight = $_POST['flight_id'] ?? '';
        $origin = $_POST['origin_airport_id'] ?? '';
        $destination = $_POST['destination_airport_id'] ?? '';
        $departure = $_POST['departure_time'] ?? '';
        $arrival = $_POST['arrival_time'] ?? '';
        echo json_encode($segment->updateFlightSegment($id, $flight, $origin, $destination, $departure, $arrival));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
