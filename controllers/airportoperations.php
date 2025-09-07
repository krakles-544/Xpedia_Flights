<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/airport.php");

$airport = new airport();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['airport_id'] ?? '';
        $code = $_POST['code'] ?? '';
        $name = $_POST['name'] ?? '';
        $cityid = $_POST['city_id'] ?? '';
        echo json_encode($airport->addAirport($id, $code, $name, $cityid));
        break;

    case "delete":
        $id = $_POST['airport_id'];
        echo json_encode($airport->deleteAirport($id));
        break;

    case "getall":
        echo $airport->getAllAirports();
        break;

    case "getone":
        $id = $_GET['airport_id'];
        echo $airport->getAirportById($id);
        break;

    case "update":
        $id = $_POST['airport_id'] ?? '';
        $code = $_POST['code'] ?? '';
        $name = $_POST['name'] ?? '';
        $cityid = $_POST['city_id'];
        echo json_encode($airport->updateAirport($id, $code, $name, $cityid));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
