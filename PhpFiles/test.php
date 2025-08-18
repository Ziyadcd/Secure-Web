<?php
session_start();
header("Content-Type: application/json");
$test=json_decode(file_get_contents("php://input"),true);
$_SESSION["Ver"] = $test["No"];
?>