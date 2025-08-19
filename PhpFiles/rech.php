<?php
session_start();
include 'Security_headers.php';

header("X-Content-Type-Options: nosniff");
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["rech"])){
    if($_POST["rech"]===""){
        $_SESSION["TRE"]=3;
        header("location: UserN.php");
exit(1);
    }
$TRE=0;
$array=[];
$conn = new mysqli("localhost","root","","users");
if($conn->connect_error){
    die("Problem");
}
$POP="%".$_POST["rech"]."%";
$req=$conn->prepare("select * from users where nom like ?");
$req->bind_param("s",$POP);
$req->execute();
$req2=$req->get_result();
while($res=$req2->fetch_assoc()){
    $array[]=$res["nom"];
}
if(count($array)>0){
$TRE=1;
$_SESSION["FOUND"]=$array;
}else{
    $TRE=-1;
}
$_SESSION["TRE"]=$TRE;

header("location: UserN.php");
exit(1);
}
?>