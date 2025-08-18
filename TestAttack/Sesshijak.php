<?php
session_start();
$_SESSION["Us"]="Attack";

header("Location: ../PhpFiles/Admin.php");
exit(1);
?>