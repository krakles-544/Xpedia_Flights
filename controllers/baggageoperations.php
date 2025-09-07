<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/baggage.php");

$baggage = new baggage();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['baggage_id'] ?? '';
        $bid = $_POST['booking_item_id'] ?? '';
        $pieces = $_POST['pieces'] ?? '';
        $weight = $_POST['weight_kg'] ?? '';
        echo json_encode($baggage->addBaggage($id, $bid, $pieces, $weight));
        break;

    case "delete":
        $id = $_POST['baggage_id'];
        echo json_encode($baggage->deleteBaggage($id));
        break;

    case "getall":
        echo $baggage->getAllBaggage();
        break;

    case "getone":
        $id = $_GET['baggage_id'];
        echo $baggage->getBaggageById($id);
        break;

    case "update":
        $id = $_POST['baggage_id'] ?? '';
        $bid = $_POST['booking_item_id'] ?? '';
        $pieces = $_POST['pieces'] ?? '';
        $weight = $_POST['weight_kg'] ?? '';
        echo json_encode($baggage->updateBaggage($id, $bid, $pieces, $weight));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
