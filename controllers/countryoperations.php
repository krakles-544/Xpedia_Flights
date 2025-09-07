<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/country.php");

$country = new country();

// Determine action from query parameter
$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['country_id'] ?? '';
        $name = $_POST['name'] ?? '';
        $iso = $_POST['iso_code'] ?? '';
        echo json_encode($country->addCountry($id, $name, $iso));
        break;

    case "delete":
        $id = $_POST['country_id'];
        echo json_encode($country->deleteCountry($id));
        break;

    case "getall":
        echo $country->getAllCountries();
        break;

    case "getone":
        $id = $_GET['country_id'];
        echo $country->getCountryById($id);
        break;

    case "update":
        $id = $_POST['country_id'] ?? '';
        $name = $_POST['name'] ?? '';
        $iso = $_POST['iso_code'] ?? '';
        echo json_encode($country->updateCountry($id, $name, $iso));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
