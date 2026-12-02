<?
$con = new mysqli("localhost", "root", "", "sia-php");
if ($con->connect_error) 
    die("Connection failed: " . $con->connect_error);