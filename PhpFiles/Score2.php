<?php
include 'Security_headers.php';
session_start();
header("X-Content-Type-Options: nosniff");
if($_SESSION["Us"] === NULL){
    header("location: SignIn.php");
}
header("Content-Type: application/json");
$data = file_get_contents("php://input");
$decode = json_decode($data,true);
$score = $decode["Score2"];

$conn = new mysqli("localhost","root","","users");
if($conn->connect_error){
    die("Problem");
}

$sc=$conn->prepare("update users set Score=? where nom = ?");
$sc->bind_param("is",$score,$_SESSION["Us"]);
$sc->execute();
?>