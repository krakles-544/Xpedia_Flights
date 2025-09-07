<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("../models/user.php");

$user = new user();

$action = $_GET['action'] ?? '';

switch($action) {
    case "add":
        $id = $_POST['user_id'] ?? '';
        $first = $_POST['first_name'] ?? '';
        $last = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        echo json_encode($user->addUser($id, $first, $last, $email));
        break;


    case "delete":
        $id = $_POST['user_id'];
        echo json_encode($user->deleteUser($id));
        break;

    case "getall":
        echo $user->getAllUsers();
        break;

    case "getone":
        $id = $_GET['user_id'];
        echo $user->getUserById($id);
        break;

    case "update":
        $id = $_POST['user_id'] ?? '';
        $first = $_POST['first_name'] ?? '';
        $last = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        echo json_encode($user->updateUser($id, $first, $last, $email));
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid action"]);
}
?>
