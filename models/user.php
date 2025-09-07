<?php
require_once("db.php");

class user extends db {

    // Add a new user
    function addUser($userid, $firstname, $lastname, $email){
        $sql = "CALL AddUser('{$userid}', '{$firstname}', '{$lastname}', '{$email}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"User added successfully"];
}


    // Delete a user
    function deleteUser($id){
        $sql = "CALL DeleteUser('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"User deleted successfully"];
    }

    // Get all users
    function getAllUsers(){
        $sql = "CALL GetAllUsers()";
        return $this->getJSON($sql);
    }

    // Get a single user by ID
    function getUserById($id){
        $sql = "CALL GetUserById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update a user
    function updateUser($id, $firstname, $lastname, $email){
        $sql = "CALL UpdateUser('{$id}', '{$firstname}', '{$lastname}', '{$email}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"User updated successfully"];
    }
}
?>
