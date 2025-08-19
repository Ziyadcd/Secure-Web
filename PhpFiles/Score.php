<?php
session_start();
include 'Security_headers.php';

if($_SESSION["Us"] === NULL){
    header("location: SignIn.php");
}
 header('Content-Type: application/json');

$conn = new mysqli("localhost","root","","users");
if($conn->connect_error){
    die("Problem");
}

$sc=$conn->prepare("select Score from users where nom = ?");
 $sc->bind_param("s",$_SESSION["Us"]);
 $sc->execute();
 $res=$sc->get_result();
 $res2=$res->fetch_assoc();
 echo json_encode(['Score' => $res2['Score']]);
 $conn->close();
?>