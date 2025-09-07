<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/traveler.php");

$traveler = new traveler();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['traveler_id'] ?? '';
        $uid = $_POST['user_id'] ?? '';
        $fname = $_POST['first_name'] ?? '';
        $lname = $_POST['last_name'] ?? '';
        $DOB = $_POST['DOB'] ?? '';
        $passport = $_POST['passport_number'] ?? '';
        echo json_encode($traveler->addTraveler($id, $uid, $fname, $lname, $DOB, $passport));
        break;

    case "delete":
        $id = $_POST['traveler_id'];
        echo json_encode($traveler->deleteTraveler($id));
        break;

    case "getall":
        echo $traveler->getAllTravelers();
        break;

    case "getone":
        $id = $_GET['traveler_id'];
        echo $traveler->getTravelerById($id);
        break;

    case "update":
        $id = $_POST['traveler_id'] ?? '';
        $uid = $_POST['user_id'] ?? '';
        $fname = $_POST['first_name'] ?? '';
        $lname = $_POST['last_name'] ?? '';
        $DOB = $_POST['DOB'] ?? '';                 
        $passport = $_POST['passport_number'] ?? '';
        echo json_encode($traveler->updateTraveler($id, $uid, $fname, $lname, $DOB, $passport));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
