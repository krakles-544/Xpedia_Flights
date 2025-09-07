<?php
require_once("db.php");

class country extends db {

    // Check if a country exists
    function checkCountry($id){
        $sql = "CALL CheckCountryExists('{$id}')";
        $result = $this->getData($sql);
        $row = $result->fetch(PDO::FETCH_ASSOC);
        return $row['exists_flag'] == 1;
    }

    // Add a new country
    function addCountry($id, $name, $iso){
        if ($this->checkCountry($id)) {
            return ["status"=>"error","message"=>"Country already exists"];
        }

        $sql = "CALL AddCountry('{$id}', '{$name}', '{$iso}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Country added successfully"];
    }

    // Delete a country
    function deleteCountry($id){
        $sql = "CALL DeleteCountry('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Country deleted successfully"];
    }

    // Get all countries
    function getAllCountries(){
        $sql = "CALL GetAllCountries()";
        return $this->getJSON($sql);
    }

    // Get details of a single country
    function getCountryById($id){
        $sql = "CALL GetCountryById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update a country
    function updateCountry($id, $name, $iso){
        $sql = "CALL UpdateCountry('{$id}', '{$name}', '{$iso}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"Country updated successfully"];
    }
}
?>
