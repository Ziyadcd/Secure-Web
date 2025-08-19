<?php
include 'Security_headers.php';

session_start();
header("X-Content-Type-Options: nosniff");
if($_SESSION["Us"] != "Admine"){
    header("location: SignIn.php");
}
if(!isset($_SESSION["Key2"])){
    die("Who Are You");
}
if(!isset($_SESSION["KO"]))
$_SESSION["KO"]=bin2hex(random_bytes(32));

$conn = new mysqli('localhost','root','','users');
if($conn->connect_error){
    echo "We Got a Problem".$conn->connect_error;
}else{
    $A=$conn->prepare("select * from users");
    $A->execute();
    $B=$A->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CssFiles/Admin.css">
    <title>Welcome Admine</title>
</head>
<body>
 <H3 style="color:white;">Users Managment</H3>
 <div class="TAB0">
 <div class="TAB">
    <table class="table table-bordered w-100">


<?php
$online="Offline";
$sus="";
while($Fix = $B->fetch_assoc()){
  $A12=$conn->prepare("select last_seen from sess where sess_id=? and last_seen >= UNIX_TIMESTAMP(NOW())-20");
  $A12->bind_param("s",$Fix['nom']);
    $A12->execute();
    $B12=$A12->get_result();
    $K1="%<%";
    $K2="%>%";
    $K3="%'%";
    $A0=$conn->prepare("select cm from comments where nom=? and (cm like ? or cm like ? or cm like ?)");
  $A0->bind_param("ssss",$Fix['nom'],$K1,$K2,$K3);
    $A0->execute();
    $B0=$A0->get_result();
    if($B0->fetch_assoc()){
        $sus="Suspect !!";
    }else{
        $sus="";
    }
    if($Fix['nom'] != "Admine"){
        
echo "<tr>";
echo "<td>" .htmlspecialchars($Fix['nom']); echo "</td>
     <td>
<form action='Delete.php' method=post>
        <button style='background-color :orange; color : white;'>Delete</button>
        <input type='hidden' value='{$Fix['nom']}' name='DTHIS'>
        <input type='hidden' value='{$_SESSION['KO']}' name='test'>
</form>
    </td>
    <td>
<form action='Modify.php' method=post>
    <button style='color : white; background-color: Red;'>Ban</button>
    <input type='hidden' value='{$Fix['nom']}' name='DTHIS'>
    <input type='hidden' value='{$_SESSION['KO']}' name='test'>
</form>
    </td>
    <td>
     {$online}
    </td>
    <td>
{$sus}
    </td>
</tr>";
    
}
}
?>
 </table>
</div>
</div>
<br>
<div class="but2">
  <a href="Logout.php" class="but">Log Out</a>
    <a href="UserN.php" class="but">User Page</a> 
    </div>
</body>
</html>

<?php
$conn->close();
$A->close();
?>