<?php
include 'Security_headers.php';

session_start();
header("X-Content-Type-Options: nosniff");
$Long=0;
if($_SESSION["Us"] === NULL){
    header("location: SignIn.php");
}
$_SESSION["Key2"] = $_POST["Key2"] ?? $_SESSION["Key2"] ?? -1;
if(!isset($_SESSION["Key2"]) || $_SESSION["Key2"] === -1){
    die("Who Are you ??");
}else{
$EX = $_SESSION["TRE"] ?? 0;
unset($_SESSION["TRE"]);
$conn = new mysqli("localhost","root","","users");
if($conn->connect_error){
    die("Problem");
}
if(!isset($_SESSION["Key"])){
$_SESSION["Key"]=bin2hex(random_bytes(32));
}
$Sla=$conn->prepare("select nom,slayer from users order by slayer DESC limit 3");
$Sla->execute();
$sla2=$Sla->get_result();
$V2 = $conn->prepare("select last_seen from sess Where sess_id=?");
$ses=$_SESSION["Us"];
$V2->bind_param("s",$ses);
 $V2->execute();
 $test3 = $V2->get_result();
$time11 = (new DateTime())->getTimestamp();
if($test =$test3->fetch_assoc()){
    $ses2=$conn->prepare("update sess set last_seen=? where sess_id=?");
$ses2->bind_param("is",$time11,$ses);
$ses2->execute();
$ses2->close();
    }else{
$V3=$conn->prepare("insert into sess(last_seen,sess_id) values(?,?)");
$V3->bind_param("is",$time11,$ses);
$V3->execute();
$V3->close();
    }
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["said"]) ){
    if($_POST["Key"] != $_SESSION["Key"]){
        die("Get Out");
    }
    if(strlen($_POST["said"])>25){
        $Long=1;
    }else{

$cm = $_POST["said"];
$time = new Datetime();
$time2 = $time->format("Y-m-d H:i:s");
$nom = $_SESSION["Us"];
$V = $conn->prepare("insert into comments values(?,?,?)");
$V->bind_param("sss",$cm,$nom,$time2);
$V->execute();
$V->close();
//First One
    }

}

$user22=$conn->query("select COUNT(*) as GG from sess where last_seen >= UNIX_TIMESTAMP(NOW())-20 ");
$mm=$user22->fetch_assoc();

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Montains</title>
    <link rel="stylesheet" href="../CssFiles/UserN.css">
</head>
<body>
   
    <header class="head1">
        <h2>Welcome To Our Site Mr <?php echo htmlspecialchars($_SESSION["Us"]); ?></h2>
    </header>
    <a href="UserN.php" class="but">Media</a>
     
    <a href="Com.php" class="but" >Games</a>
    <a href="Logout.php" class="but">Log out</a>
     <?php
 if($_SESSION["Us"] == "Admine"){
    echo"<a href='Admin.php' class='but'>User Manager</a>";
 }
 ?>
     <div class="count"><h4> <?php echo $mm["GG"].'  '; ?>User Are Online</h4></div>
<div class="two">
    <form action="UserN.php" method="post">
        
<div class="hello">
    <main>
        <h4>Give Your Comments :</h4>
        <input type="text" name="said">
        <input type="submit" name="Sub" class="Sub" value="Send">
        <input type="hidden" name="Key" value="<?php echo $_SESSION["Key"];?>">
        <?php 
        if($Long===1)
        echo"<p style='color:red;'>Too long</p>";
        ?>
    </main>
 </div>
  </form>

 <div class="cher">
    <form action="rech.php" method="post">
        <p>cherche for freinds</p>
        <input type="text" name="rech" id="sub1">
        <input type="submit" value="Cherche" id="sub">

        <?php
        if($EX===1){
            $COUNT=1;
                foreach($_SESSION["FOUND"] as $name){
echo"<br>".htmlspecialchars($name)." has been Found";
if($COUNT >= 3){
    echo "<br>3 Users Max";
    break;
}
$COUNT++;
            }}
        if($EX===-1)
            echo "<br><br>Not Found !!";
        if($EX===3){
            echo "<br><br>Type Something";
        }
        ?></p>
    </form>
 </div>
</div>
<div class="Global">
    <h2>Top Slayers</h2>
    <?php
    $SLI=1;
    while($sla3=$sla2->fetch_assoc()){
        echo "<p>".$SLI.".  <span>".$sla3["nom"]."</span> Slayed the Boss ".$sla3["slayer"]." Times</p>";
        $SLI++;
    }
    ?>
</div>
</body>
</html>

