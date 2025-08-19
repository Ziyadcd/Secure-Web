<?php
include 'Security_headers.php';

session_start();
header("X-Content-Type-Options: nosniff");
 if(strlen($_POST["DTHIS"]) === 0){
    header('location: SignIn.php');
    exit();
 }
 if(!isset($_POST["test"])){
die("This site is dungerous !!");
 }else{

    $date= new DateTime();
    $date2=$date->format("Y-m-d:H-i-s"); 
$conn = new mysqli('localhost','root','','users');
$A=$conn->prepare("Update users set Btime = ? where nom = ?");
$A->bind_param("ss",$date2,$_POST['DTHIS']);
$A->execute();
$A->close();
header("Location: Admin.php");
    exit();
 }
?>