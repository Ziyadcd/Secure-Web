<?php
include 'Security_headers.php';

session_start();
header("X-Content-Type-Options: nosniff");
if($_SESSION["Us"] === NULL){
    header("location: SignIn.php");
}
if(!isset($_SESSION["Key2"])){
    die("Who Are You");
}
$conn = new mysqli("localhost","root","","users");
if($conn->connect_error){
    die("Problem");
}
$date= (new DateTime())->getTimestamp();
$last =$conn->prepare("update sess set last_seen=? where sess_id=?");
$last->bind_param("is",$date,$_SESSION["Us"]);
$last->execute();
$last->close();
$V = $conn->query("Select * from comments order by Dt desc");
$user22=$conn->query("select COUNT(*) as GG from sess where last_seen >= UNIX_TIMESTAMP(NOW())-20 ");
$mm=$user22->fetch_assoc();
$SFF=$conn->query("select * from users order by Score DESC limit 3");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Montains</title>
    <link rel="stylesheet" href="../CssFiles/Com.css">
</head>
<body>
    <header class="head1">
        <h2>Welcome To Our Site Mr <?php echo htmlspecialchars($_SESSION["Us"]); ?></h2>
    </header>
    <a href="UserN.php" class="but">Media</a>
    <a href="Com.php" class="but">Games</a>
    <a href="Logout.php" class="but">Log out</a>
         <div class="count"><h4> <?php echo $mm["GG"].'  '; ?>User Are Online</h4></div>

     <?php
 if($_SESSION["Us"] == "Admine"){
    echo"<a href='Admin.php' class='but'>User Manager</a>";
 }
 
 ?>
 <div class="Us3">
 <div class="Us2">
    <h2 class="Top3">Top 3 Player</h2>
    <?php
    while($res55=$SFF->fetch_assoc()){
        echo"<p><span>".$res55['nom']."</span> : ".$res55['Score']."<p>";
    }
    ?>
</div>
</div>
 <div class="Game2">
   <div class="Game">
    <audio src="../Music/expl.mp3" id="expl"></audio>
    <audio src="../Music/mons.mp3" id="mons"></audio>
        <audio src="../Music/sle.mp3" id="enm"></audio>
        <audio src="../Music/amb.mp3" id="stick"></audio>
        <audio src="../Music/enm.wav" id="enm2"></audio>
    <p>Space Game</p>
    <p class="Pre"id="Pre" style="color: White;
    position: absolute;
    top:320px;
         cursor: pointer;

    ">Press E to Start !!</p>
    <p style="color: White;
    position: absolute;
    top:240px;
    right:470px;
         cursor: pointer;" id="boss"></p>
   <h4 class="rank" id="rank"></h4>
   <audio src="../Music/sle.mp3" id="man"></audio>
   <audio src="../Music/las.mp3" id="las"></audio>
   <audio src="../Music/epic.mp3" id="epic"></audio>
   <canvas id="myCanvas" width="250" height="150" style="border:1px solid white; background-color:none;"></canvas>

    <script>
let gameover=true
                let soundstick = document.getElementById("stick")
             let soundepic = document.getElementById("epic")
                          let soundexpl = document.getElementById("expl")
function soundexpl2(){
            soundexpl.currentTime=0
            soundexpl.play()
        }
function soundsti(){
            soundstick.currentTime=0
            soundstick.play()
            soundstick.loop=true
        }
        function soundepic2(){
            soundepic.currentTime=0
            soundepic.play()
            soundepic.loop=true
            soundepic.volume=0.8
            
        }
        let Life=[1,1,1]
        let start=false
const shield = new Image()
shield.src="../photo/sild.webp"
        const canvas = document.getElementById("myCanvas");
const ctx = canvas.getContext("2d");
const pick = new Image()
pick.src="../photo/pick.png"
const spaceS = new Image()
    spaceS.src ="../photo/SPSHV2.png"
    const meo= new Image()
    meo.src="../photo/meo.png"
    const vill2=new Image()
    vill2.src="../photo/villain2.png"
     const vill3=new Image()
    vill3.src="../photo/villain3.png"
const image2 = new Image()
image2.src="../photo/stars.jpg"
const Villain = new Image()
Villain.src="../photo/Villain.png"
let back=false
let ysh =10
// BOSS FUNCTION
function BossFight(){
        soundepic2()
        soundstick.pause()
    soundstick.currentTime=0
document.getElementById("boss").innerHTML="Boss Fight !!"
let Fl=0
let FlashBoss = setInterval(() => {
    if(Fl % 2 ===0){
        document.getElementById("boss").innerHTML="Boss Fight !!"
    }else{
        document.getElementById("boss").innerHTML=""
    }
    Fl++
    if(Fl === 9){
        clearInterval(FlashBoss)
    }
}, 50);  
            

}
// END BOSS FUNCTION
image2.onload=function (){
back=true
};

            ctx.drawImage(image2, 0, 0, canvas.width, canvas.height);

        document.addEventListener("keydown",function(e){
            if(e.key === "E" || e.key ==="e" && !start){
                start=true
                document.getElementById("Pre").innerText=""
                        soundsti()
                        soundepic.play().then(() => {
            soundepic.pause();
            soundepic.currentTime = 0;
        });
                wholeGame();
            }
        })
        function wholeGame(){
                    let sounds4 = document.getElementById("las")
                    let sounds = document.getElementById("mons")
                    let sounds2 = document.getElementById("man")
                    let sounds3 = document.getElementById("enm")
                                        let sounds5 = document.getElementById("enm2")



        function soundla(){
            sounds4.currentTime=0
            sounds4.play()
        }
        function sound5(){
            sounds5.currentTime=0
            sounds5.play()
        }

        function sound(){
            sounds.currentTime = 0
            sounds.play()
        }
         function sound2(){
            sounds2.currentTime = 0
            sounds2.play()
        }
        function sound3(){
            sounds3.currentTime = 0
            sounds3.play()
        }
        let Score = 0;

let bosC=0
let raw=100;
let col=100;
let wid=4;
let hig=6;
let csh=0
let VLife=[1,1,1,1,1,1,1,1,1,1,1,1,1,1,1]
let road =1
let rand11 = (Math.floor(Math.random() * canvas.height))

        Which = Math.floor(Math.random()*10)
        let Scoretest;

        Which2 = Math.floor(Math.random()*10)
        let vy= -40
        let vx=raw
let i=0
let gunX=0;
let bossOst=true
let gunY=0;
let gunA=false;
let flash=false
let interv;
let deathsound=false
let prevN
let VW=Math.floor(Math.random()*10)
let ysh=10
let vx2=-45
let vy2=1
function ini2(){
vx2=-45
vy2=1 
}
let VDONE=false
let dest =false
let Pha={}
let Pi=0
function DeathBossF(){
    if(VLife.length === 0){
        let NNN=1
        Score+=2000
        Pha[Pi]=true
        Pi++
                             document.getElementById("rank").innerText="Your Score is " + Score;
                             fetch("slayer.php",{
                                method:"POST",
                                headers:{"Content-Type":"application/json"},
                                body: JSON.stringify({
                                    KO : NNN
                                })
                             })
        let Fl=0
        let FlashBoss = setInterval(() => {
    if(Fl % 2 ===0){
                        document.getElementById("boss").innerHTML="YOU WON !!"
    }else{
        document.getElementById("boss").innerHTML=""
    }
    Fl++
    if(Fl === 9){
        clearInterval(FlashBoss)
    }
}, 50);
      VDONE=true
      FlashV=true
                     
  
    }
}


         function YouCooked(){
          ctx.drawImage(image2, 0, 0, canvas.width, canvas.height);
document.getElementById("Pre").innerHTML="You Cooked Press E For Restart";
clearInterval(interv)
clearInterval(test)
document.removeEventListener("keydown",move22)
 document.addEventListener("keydown",function(e){
    if(e.key==="E" || e.key==="e"){
location.reload()

    }
 })
         }

function drawLifes(){
     for (let N=0;N<=Life.length;N++){
        if((Life.length) === N){
    ysh=10
    break
 }
 ctx.drawImage(shield,ysh,10,13,13)
 ysh+=15
 
}
}
function NewVillainP(){
    vy= -40
   vx=raw
     Vshoty=vy+94
     Vshotx=vx+23
     One=false
     goingDown=true
}
// GUN Function
function Gun(){
   drawLifes()
    ctx.drawImage(image2, 0, 0, canvas.width, canvas.height);
    vilShot()
   if(bosC===1){
                ctx.drawImage(Villain,vx,vy,50,50)
              
   }

gunY-=8
            ctx.drawImage(meo,rand11,road,3,5);

    ctx.drawImage(spaceS, raw, col, 20, 20);

if(gunA){
ctx.fillStyle="white"
ctx.fillRect(gunX,gunY,3,5)

}
if(One){
         ctx.fillStyle = "white";
            ctx.fillRect(Vshotx,Vshoty, 3, 5);
                
   }
if(gunY < 0){
    clearInterval(interv)
    gunA = false
}
}
let is=0
let vyB=0
let randVP=Math.floor(Math.random()*10)
let secondV=false
let VFC=0
let Vshoty=vy+94
let Vshotx=vx+23
let Vshoty2=vy2
let Vshotx3=vx2
let Vshoty3=vy2
let Vshotx4=vx2
let Vshoty4=vy2
let Vshotx2=vx2
let FlashV2=false
let goingDown = true
let One=false
let FlashV=false
let FirstV=false
let One2=false
let One3=false
let One4=false
// Villaine Shoter
function vilshot2(){
    if(randVP<=5){
    if(vx2===40){
        Vshoty2=vy2+30
Vshotx2=vx2+10
        One2=true
    }
    if(vx2===110){
         Vshotx3=vx2+10
 Vshoty3=vy2+30
 One3=true
    }
    if(vx2===190){
         Vshotx4=vx2+10
 Vshoty4=vy2+30
 One4=true
    }
    if(vx2===360){
        vx2=-45
        VW=Math.floor(Math.random()*10)
        randVP=Math.floor(Math.random()*10)
    }
}else{
if(vx22===40){
        Vshoty2=vy2+30
Vshotx2=vx22+10
        One2=true
    }
    if(vx22===110){
         Vshotx3=vx22+10
 Vshoty3=vy2+30
 One3=true
    }
    if(vx22===190){
         Vshotx4=vx22+10
 Vshoty4=vy2+30
 One4=true
    }
    if(vx22===-160){
        vx22=300
        VW=Math.floor(Math.random()*10)
        randVP=Math.floor(Math.random()*10)
    }
}
}
function vilShot(){
    if(vy<= 18 &&vy>=12 && !One){
One=true
}   
}
let vx22=300
// DRAW FUNCTION
function draw(){
    if(gameover){

    ctx.drawImage(image2, 0, 0, canvas.width, canvas.height);
    //test
    if(VW<=5 && bosC===1){
        if(randVP<=5){
vx2++
        }
        if(randVP>5){
            vx22--
        }
vilshot2()
if(gunX > vx2 &&  gunX < vx2 + 45 && gunY > vy2 && gunY < vy2 + 45 && randVP<=5){
        gunY=-999
        FlashV2=true
      VLife.pop()
    DeathBossF()
    }
    if(gunX > vx22 &&  gunX < vx22 + 45 && gunY > vy2 && gunY < vy2 + 45 && randVP>5){
        gunY=-999
        FlashV2=true
      VLife.pop()
    DeathBossF()
    }
if(One2){
    ctx.fillStyle="White"
ctx.fillRect(Vshotx2,Vshoty2,3,5)
Vshoty2++
 if(Vshoty2 > canvas.height) 
                One2 = false;
}
if(One3){
    ctx.fillStyle="White"
ctx.fillRect(Vshotx3,Vshoty3,3,5)
Vshoty3++
 if(Vshoty3 > canvas.height) 
                One3 = false;
}
if(One4){
    ctx.fillStyle="White"
ctx.fillRect(Vshotx4,Vshoty4,3,5)
Vshoty4++
 if(Vshoty4 > canvas.height) 
                One4 = false;
}
 if((Vshotx2 > raw && raw + 25 > Vshotx2 && Vshoty2 > col && Vshoty2 < col +25 && One2)||(Vshotx3 > raw && raw + 25 > Vshotx3 && Vshoty3 > col && Vshoty3 < col +25 && One3)||(Vshotx4 > raw && raw + 25 > Vshotx4 && Vshoty4 > col && Vshoty4 < col +25 && One4)){
         if(Life.length === 0){
            YouCooked()
            gameover=false
        }
        if(!flash){ 
            if(is===0){
            sound5()
            is=1
        }
        Life.pop();
        dest=true
        flash=true
    }
    
}
    }
    if(bosC===1 && VW<=5){
    if(!FlashV2){ 
        if(randVP<=5)
 ctx.drawImage(vill2,vx2,vy2,50,50)
 if(randVP>5)
     ctx.drawImage(vill3,vx22,vy2,50,50)

    }else{
if(VFC % 2 === 0){
      if(randVP<=5)
 ctx.drawImage(vill2,vx2,vy2,50,50)
 if(randVP>5)
     ctx.drawImage(vill3,vx22,vy2,50,50)
VFC++
}else{
    VFC++
}
if(VFC >= 8 && !VDONE){
VFC=0
FlashV2=false
}
if(VFC === 4 && VDONE){
soundexpl2()
}
if(VFC >= 140 && VDONE){
VFC=0
FlashV2=false
        One=false
        bosC=0

                One2=false
        One3=false
        One4=false
        soundsti()
                soundepic.pause()
                soundepic.currentTime=0
}
    }
    }
//end test
    if(Score >= 1000 && bosC === 0 && !FirstV){
        FirstV=true
        BossFight()
        bosC=1
    }
    
    
    if(bosC===1 && VW>5){
    if(gunX > vx &&  gunX < vx + 35 && gunY > vy && gunY < vy + 35){
        gunY=-999
        FlashV=true
      VLife.pop()
    DeathBossF()
    }
}
    if(Vshotx > raw && raw + 25 > Vshotx && Vshoty > col && Vshoty < col +25 && One){
         if(Life.length === 0){
            YouCooked()
            gameover=false
        }
        if(!flash){ 
            if(is===0){
            sound5()
            is=1
        }
        Life.pop();
        dest=true
        flash=true
    }
}
   if(bosC===1 && VW>5){
    if(!FlashV){ 
 ctx.drawImage(Villain,vx,vy,50,50)
    }else{
if(VFC % 2 === 0){
     ctx.drawImage(Villain,vx,vy,50,50)
VFC++
}else{
    VFC++
}
if(VFC >= 8 && !VDONE){
VFC=0
FlashV=false
}
if(VFC === 4 && VDONE){
soundexpl2()
}
if(VFC >= 140 && VDONE){
VFC=0
FlashV=false
        One=false
                One2=false
        One3=false
        One4=false

        bosC=0

                soundsti()
                soundepic.pause()
                soundepic.currentTime=0
}
    }
    

 if(VW>5 && bosC===1){
      if(vy>=12){
                    vilShot()
                goingDown=false              
            }
         if(goingDown && vy < 12){
            vy+=0.5
          
         }else if(!goingDown){
           
    vy-=0.5
    if(vy<=-90){
        NewVillainP()
        VW=Math.floor(Math.random()*10)
    }
         }
        }
}

   if(One){
         ctx.fillStyle = "white";
            ctx.fillRect(Vshotx,Vshoty, 3, 5);
                     Vshoty+=2

            if(Vshoty > canvas.height) 
                One = false;
   }
           
        
  drawLifes()
if(gunA){
ctx.fillStyle="white"
ctx.fillRect(gunX,gunY,3,5)
}
    if(!dest && ((rand11 > raw && rand11 < raw + 25 && road > col && road < col + 25 && Which >2) || (rand11 > raw && rand11 < raw + 25 && road > col && road < col + 25 && Which <=2))){
        if(Life.length === 1){
            YouCooked()
            gameover=false
        }
        if(!flash){ 
            if(is===0){
            sound5()
            is=1
        }
        Life.pop();
        dest=true
        flash=true
    }
}
    if(flash){ 
   if(i % 2 === 0){
    ctx.drawImage(spaceS, raw, col, 20, 20);

   }
if(i>=4){
    setTimeout(() => {
        flash = false;
        is = 0;
        dest=false
    }, 1000); 
    i = 0;
}
i++
    }else{
             ctx.drawImage(spaceS, raw, col, 20, 20);

    }
ctx.clearRect(rand11,prevN,3,5)
if(Which2 >= 1 && Which2 <2){
   
             ctx.drawImage(pick,rand11,road,10,10);

}else{ 
            ctx.drawImage(meo,rand11,road,7,8);
 
}
prevN=road
}
}
let test
 test =setInterval(()=> {
                                  draw()

           if(road>=150)
            {
                rand11 = (Math.floor(Math.random() * 200))
                road=-5
                 Which2 = Math.floor(Math.random()*10)

            }
            if(Which2 >= 1 &&  Which2 < 2){
                road=road+4
            }else{ 
            road=road+4
            }


        },100)




           ctx.drawImage(spaceS, raw, col, 20, 20);
   drawLifes()
       document.getElementById("rank").innerText="Your Score is " + Score;

       let Key={}
        document.addEventListener("keydown",(e)=>{
    Key[e.key.toLowerCase()]=true
 })

 document.addEventListener("keyup",(e)=>{
    Key[e.key.toLowerCase()]=false
 })
   function move22(){
  
    if(Key["d"]){
       
        if(raw>=251){
            raw=-16;
        }else{
             
raw=raw+2
    }
 }
 if(Key["q"]){
    
    if(raw <= -16){ 
        raw=248;

    }else{ 
        
    raw=raw-2;
    }
 }
  if(Key["z"]){
   
    if(col <= -16){
        col=149;
    }else{ 
        
    col=col-2;
    }
 }
 if(Key["s"]){
    
    if(col >= 151){ 
   col = -16;
    }else{
      
 col=col+2;
    }
 }
 if((Key["k"]) && !gunA){
    
   gunX=raw+8
    gunA=true
gunY=col;

       soundla()
   interv =setInterval(() => {
    Gun()
    ysh=10
    vilShot()
   drawLifes()
    if(Which2 >= 1 && Which2 <2){
   
             ctx.drawImage(pick,rand11,road,10,10);

}else{ 
            ctx.drawImage(meo,rand11,road,7,8);
 
}

    if(( gunX < rand11 + 7 &&
    gunX + 7 > rand11 &&
    gunY < road + 7 &&
    gunY + 7 > road)){
        dest=true
        setTimeout(() => {
        dest=false
    }, 1000); 
        draw()
        road=150
        if( Which2 >= 1 && Which2 < 2){
            Score=Score+400
        }else{ 
        Score=Score+200
        }
        fetch("Score.php")
.then(data => data.json())
.then(data2 => {
    let Scoretest=data2.Score;
    if(Scoretest < Score){
            document.getElementById("rank").innerText = "Your Score is " + Score;
        fetch("Score2.php",{
            method:"POST",
            headers:{"Content-Type" : "application/json"},
            body:JSON.stringify({
Score2 : Score
            })
        })
    }
})

        document.getElementById("rank").innerText="Your Score is " + Score;

  if( Which2 >= 1 && Which2 < 2){
sound2()
        }else{ 
        sound3()
        }
    }
   }, 70);
 }
}
   
 let loopD2
function loopD(){
    move22()
    draw()
    if(!gameover){
        cancelAnimationFrame(loopD2)
    }else{
    loopD2=requestAnimationFrame(loopD)
    }
}
loopD()
}
    </script>
   </div> 
   </div>
<div class="HE">
    <p style="     text-decoration: underline;
text-align:center;color:white;    font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
">Comments</p>
<div class="hello">
    
    <div class="new">
        <?php
        
        while($result =$V->fetch_assoc()){
            if($result['nom'] === 'Admine'){
                echo "<span style='color : green;'>" . htmlspecialchars($result['nom']) . "</span> : " . htmlspecialchars($result['cm']). "<br><br>";
            }else{
            echo "<span style='color : red;'>".htmlspecialchars($result['nom'])."</span> : " .htmlspecialchars($result['cm'])."<br><br>";
        }
            
            
        }
        ?>
    </div>
 </div>
            

 </div>
 <div class="gui">
 <div class="guide">
    <h1 class="h4guide">Guide</h1>
   <h4 >Q for Right</h4>
    <h4 >D for left</h4>
    <h4 >S for down</h4>
    <h4 >Z for Up</h4> 
    <h4 >K for shoting</h4>
 </div>
 </div>
</body>
</html>