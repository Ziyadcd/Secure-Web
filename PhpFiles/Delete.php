<?php
session_start();
include 'Security_headers.php';

header("X-Content-Type-Options: nosniff");
 if(strlen($_POST["DTHIS"]) === 0 ){
    header('location: SignIn.php');
    exit();
 }
if($_SESSION["KO"] != $_POST["test"]){
    die("get Out");
}
$conn = new mysqli('localhost','root','','users');
if($conn->connect_error){
    die('error :'.$conn->connect_error);
}else{
    $A = $conn->prepare("delete from users where nom = ?");
    $A->bind_param("s",$_POST['DTHIS']);
    $A->execute();
}
header("location: Admin.php");
?>