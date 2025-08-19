<?php
session_start();
include 'Security_headers.php';

header("X-Content-Type-Options: nosniff");
if($_SESSION["Us"] === NULL){
    header("location: SignIn.php");
}
header("Content-Type: application/json");
$data = file_get_contents("php://input");
$data2= json_decode($data,true);
$conn = new mysqli("localhost","root","","users");
if($conn->connect_error){
    die("Problem");
}

$sc=$conn->prepare("select slayer from users where nom = ?");
$sc->bind_param("s",$_SESSION["Us"]);
$sc->execute();
$sc2=$sc->get_result();
$sc3=$sc2->fetch_assoc();
$res=$sc3["slayer"]+$data2["KO"];
$sc=$conn->prepare("update users set slayer=? where nom = ?");
$sc->bind_param("is",$res,$_SESSION["Us"]);
$sc->execute();
$conn->close()
?>