<?php
session_start();
include 'Security_headers.php';
header("Content-Type: application/json");
$test=json_decode(file_get_contents("php://input"),true);
$_SESSION["Ver"] = $test["No"];
?>