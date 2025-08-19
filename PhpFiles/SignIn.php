<?php
include 'Security_headers.php';

session_set_cookie_params([
    "lifetime"=>3600,
    "path"=>"/",
    "secure"=>true,
    "httponly"=>true,
]);
session_start();
header("X-Content-Type-Options: nosniff");
session_regenerate_id(true);
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);
if(!$redis->ping()){
    die("You Need To active Your Redis");
}
$ip = $_SERVER["REMOTE_ADDR"] ?? "UNKNOWN";
$Ver = $_SESSION["Ver"] ?? -1;
unset($_SESSION["Ver"]);
$_SESSION['login_attempts']=0;

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["Nom"]) && isset($_POST["password"])){
$conn =  new mysqli('localhost','root','','users');

if($conn->connect_error){
die("Problem de Sql");
}
$A=$conn->prepare("select * from users where nom =?");
$A->bind_param("s",$_POST["Nom"]);
$A->execute();
$B=$A->get_result();
$fff=false;
if($result = $B->fetch_assoc()){
   
    $L=$result["nom"];
    $JA=(int)$redis->get($L);
     if(($timeB = $result["Btime"]) != NULL){
          $Cal = new DateTime($result["Btime"]);
       $now = new DateTime();
    if(($now->getTimestamp() - $Cal->getTimestamp()) >= 60){
        $S =$conn->prepare("update users set Btime = NULL where nom = ? ");
$S->bind_param("s",$result["nom"]);
$S->execute();
$S->close();
$JA=0;
$redis->set($L,0);
    }else{
        $_SESSION["Ver"]=123;
        header("Location: SignIn.php");
exit();
    }
    }  
    
if(password_verify($_POST["password"],$result["passwrd"]) && $JA<= 3 && $result["Btime"]===NULL){
    $_SESSION["Key2"]=bin2hex(random_bytes(32));
    echo'<form id="send" action="UserN.php" method="POST">
        <input type="hidden" name="Key2"  value="'.$_SESSION["Key2"].'">
    </form>
    <script>
    document.getElementById("send").submit()
    </script>
    ';
    
$_SESSION["Us"] = $_POST["Nom"];
exit();
}else if(!password_verify($result["passwrd"],$_POST["password"]) && $JA<=3){
    $JA=$redis->incr($L);
    $Ver = 2;
}else if( $JA> 3 || $result["Btime"] != NULL){
    $Ver = 123;
    $BAN = $conn->prepare("update users set Btime =?,ip_add=? where nom=?");
    $time = new DateTime();
    $time2 = $time->format("Y-m-d H:i:s");
    $BAN->bind_param("sss",$time2,$ip,$_POST["Nom"]);
    $BAN->execute();
    $BAN->close();
}
}else{
    $_SESSION['Ver']=33;
    header("Location: SignIn.php");
exit();
}
$_SESSION['Ver'] = $Ver;
$A->close();
$B->close();
$conn->close();
sleep(2);
header("Location: SignIn.php");
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Space Web</title>
    <link rel="stylesheet" href="../CssFiles/SignIn.css">
</head>
<body>
    
    <form action="SignIn.php" method="post">
    <header class="HelloBig">
        <h2 class="Hello">Hello to Space Web</h2>
    </header>
    <?php
    if($Ver===2){
    echo"<div class='Error'>Wrong Password</div>";
}
if($Ver===22){
    echo"<div class='Error'>Empty Input</div>";
}
if($Ver===33){
    echo"<div class='Error'>User Not Exist</div>";
}
if($Ver===123){
    echo"<div class='Error'>You Banned Try Later</div>";
}


    ?>
    <main>
<div class="Si">
<h3>Sign in</h3>
<input type="text" id="Nom" name="Nom" placeholder="Nom" class="btn2">
<input type="password" name="password" id="pass" placeholder="Password"class="btn2">
<button class="btn" id="btn">Submit</button>

<a class="AA" href="registration.php">Registration</a>
</div>
</main>
</form>
<script>
    let a = document.getElementById("btn");
    let b = document.getElementById("Nom");
    let c =document.getElementById("pass");
    a.addEventListener("click",(event)=>{
        if(b.value ==="" && c.value ===""){
            event.preventDefault();
            fetch("test.php",
            {method:"POST",
               headers:{"Content-Type":"application/json"},
               body:JSON.stringify({
                No : 22
               }) 
            })
            .then(()=>{
                location.reload();
            })
        }
    })
</script>
</body>
</html>