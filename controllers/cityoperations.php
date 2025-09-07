<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/city.php");

$city = new city();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['city_id'] ?? '';
        $name = $_POST['name'] ?? '';
        $citycode = $_POST['iata_city_code'] ?? '';
        $countryid = $_POST['country_id'] ?? '';
        echo json_encode($city->addCity($id, $name, $citycode, $countryid));
        break;

    case "delete":
        $id = $_POST['city_id'];
        echo json_encode($city->deleteCity($id));
        break;

    case "getall":
        echo $city->getAllCities();
        break;

    case "getone":
        $id = $_GET['city_id'];
        echo $city->getCityById($id);
        break;

    case "update":
        $id = $_POST['city_id'] ?? '';
        $name = $_POST['name'] ?? '';
        $citycode = $_POST['iata_city_code'] ?? '';
        $countryid = $_POST['country_id'] ?? '';
        echo json_encode($city->updateCity($id, $name, $citycode, $countryid));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
