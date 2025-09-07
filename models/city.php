<?php
require_once("db.php");

class city extends db {

    // Add a new city
    function addCity($id, $name, $citycode, $countryid){
        $sql = "CALL AddCity('{$id}', '{$name}', '{$citycode}', '{$countryid}')";
        try {
            $this->getData($sql);
            return ["status"=>"success","message"=>"City added successfully"];
        } catch (PDOException $e) {
            return ["status"=>"error","message"=>$e->getMessage()];
        }
    }

    // Delete a city
    function deleteCity($id){
        $sql = "CALL DeleteCity('{$id}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"City deleted successfully"];
    }

    // Get all cities
    function getAllCities(){
        $sql = "CALL GetAllCities()";
        return $this->getJSON($sql);
    }

    // Get city by ID
    function getCityById($id){
        $sql = "CALL GetCityById('{$id}')";
        return $this->getJSON($sql);
    }

    // Update a city
    function updateCity($id, $name, $citycode, $countryid){
        $sql = "CALL UpdateCity('{$id}', '{$name}', '{$citycode}', '{$countryid}')";
        $this->getData($sql);
        return ["status"=>"success","message"=>"City updated successfully"];
    }
}
?>
