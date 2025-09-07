<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/fareclass.php");

$fareclass = new fareclass();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['fare_class_id'] ?? '';
        $code = $_POST['code'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price_multiplier'] ?? '';
        echo json_encode($fareclass->addFareClass($id, $code, $description, $price));
        break;

    case "delete":
        $id = $_POST['fare_class_id'];
        echo json_encode($fareclass->deleteFareClass($id));
        break;

    case "getall":
        echo $fareclass->getAllFareClasses();
        break;

    case "getone":
        $id = $_GET['fare_class_id'];
        echo $fareclass->getFareClassById($id);
        break;

    case "update":
        $id = $_POST['fare_class_id'] ?? '';
        $code = $_POST['code'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price_multiplier'] ?? '';
        echo json_encode($fareclass->updateFareClass($id, $code, $description, $price));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
