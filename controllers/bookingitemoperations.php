<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/bookingitem.php");

$bookingitem = new bookingitem();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $itemid = $_POST['booking_item_id'] ?? '';
        $bookingid = $_POST['booking_id'] ?? '';
        $flightid = $_POST['flight_id'] ?? '';
        $price = $_POST['price'] ?? '';
        $status = $_POST['status'] ?? '';
        echo json_encode($bookingitem->addBookingItem($itemid, $bookingid, $flightid, $price, $status));
        break;

    case "delete":
        $id = $_POST['booking_item_id'];
        echo json_encode($bookingitem->deleteBookingItem($itemid));
        break;

    case "getall":
        echo $bookingitem->getAllBookingItems();
        break;

    case "getone":
        $id = $_GET['booking_item_id'];
        echo $bookingitem->getBookingItemById($itemid);
        break;

    case "update":
        $itemid = $_POST['booking_item_id'] ?? '';
        $bookingid = $_POST['booking_id'] ?? '';
        $flightid = $_POST['flight_id'] ?? '';
        $price = $_POST['price'] ?? '';
        $status = $_POST['status'] ?? '';
        echo json_encode($bookingitem->updateBookingItem($itemid, $bookingid, $flightid, $price, $status));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
