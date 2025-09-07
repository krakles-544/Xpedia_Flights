<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/airline.php");

$airline = new airline();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['airline_id'] ?? '';
        $name = $_POST['name'] ?? '';
        $type = $_POST['type'] ?? '';
        echo json_encode($airline->addAirline($id, $name, $type));
        break;

    case "delete":
        $id = $_POST['airline_id'];
        echo json_encode($airline->deleteAirline($id));
        break;

    case "getall":
        echo $airline->getAllAirlines();
        break;

    case "getone":
        $id = $_GET['airline_id'];
        echo $airline->getAirlineById($id);
        break;

    case "update":
        $id = $_POST['airline_id'];
        $name = $_POST['name'];
        $type = $_POST['type'];
        echo json_encode($airline->updateAirline($id, $name, $type));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
