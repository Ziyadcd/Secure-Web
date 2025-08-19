<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="../CssFiles/Reg.CSS">
</head>
<body>
    <form action="registration.php" method="post">
    <header> 
        <h2>Registrate First</h2>
    </header>
    <main>
     <h3>Registration</h3>
<input type="text" placeholder="Your name" name="name" class="btn2">
<input type="password" name="Pass" placeholder="Password" id="PASS1" class="btn2">
<input type="password" placeholder="Repeat Password"  name="Pass2"   id="PASS2" class="btn2">
<button class="btn">Submit</button>
<a href="SignIn.php">Sign In</a>
    </main>
</form>



<?php
session_start();
include 'Security_headers.php';

header("X-Content-Type-Options: nosniff");
$test=$_SESSION["testL"] ?? 3;
if($test===1){
     echo '<div class="success-message">✅ Successfully signed in!</div>';
}elseif($test===0){
         echo '<div class="NOS">❌ Sign-in failed!</div>';
}elseif($test===2){
             echo '<div class="FOR">⚠️ Upper lower or number missed in your Password</div>';

}elseif($test===10){
             echo '<div class="FOR">⚠️ User With This name already exist !!</div>';

}elseif($test===9){
             echo '<div class="FOR">⚠️ NO SPECIAL CHARS(<,/,....)!!</div>';

}
    unset($_SESSION["testL"]);

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["Pass"]) && isset($_POST["name"])){
$nom=$_POST["name"];
$Pass=$_POST["Pass"];
$Upper=false;
$lower=false;
$number=false;
$Pass2=$_POST["Pass2"];
$conn = new mysqli('localhost','root','','users');
if($conn->connect_error){
    die('Connection failed : '.$conn->connect_error);
}else{
    if(strlen($nom) > 3 && strlen($Pass) > 3 && $Pass2 === $Pass && strlen($nom) < 8){
        $A22 = $conn->prepare("select * from users where nom=?");
    $A22->bind_param("s",$nom);
    $A22->execute();
    $B22=$A22->get_result();
    if($test7=$B22->fetch_assoc()){
         $_SESSION["testL"]=10;
        header("Location: registration.php");
        exit();
    }
    for($i=0;$i<strlen($nom);$i++){
if($nom[$i]=== "<" || $nom[$i]=== ">" || $nom[$i]=== "'" ||$nom[$i]=== "/"){
    $_SESSION["testL"]=9;
    header("Location: registration.php");
        exit();
}
    }
        for($i=0;$i<strlen($Pass);$i++){
if(preg_match("/[0-9]/",$Pass[$i])){
$number=true;
}
if(preg_match("/[a-z]/",$Pass[$i])){
$lower=true;
}
if(preg_match("/[A-Z]/",$Pass[$i])){
$Upper=true;
}
        }

        if($Upper && $lower && $number){
    $Pass3=password_hash($Pass,PASSWORD_DEFAULT);
    $A = $conn->prepare("insert into users(nom,passwrd) values(?,?)");
    $A->bind_param("ss",$nom,$Pass3);
    $A->execute();
    $A->close();
    $conn->close();
    $_SESSION["testL"]=1;
        header("Location: registration.php");
        exit();
        }else{
            $_SESSION["testL"]=2;
            header("Location: registration.php");
        exit();
        }
    }else{
        $_SESSION["testL"]=0;
        header("Location: registration.php");
        exit();
    }
}

}
?>

</body>
</html>