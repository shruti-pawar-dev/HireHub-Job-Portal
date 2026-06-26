<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include'dbconnect.php';

$conn = new mysqli($severname,$username,$password,$dbname);

if($conn->connect_error){
    die("Connection failed:".$conn->connect_error);
}
/*echo "Connected sucessfully to the database!";*/
?>