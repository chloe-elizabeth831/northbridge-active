**admin log in details**
username: admin
password: admin1234

for user account create a new account 

**link**
https://s1329300.ncgrp.xyz/northbridge/dashboard.php


**use this for admin pages**
<?php
$role = $_SESSION["role"];

if ($role == "admin"){ 
?>

<?php 
}
else {
    header("Location: index.php");
}
?>

**member/admin header**
<?php 
include_once("nav.php");
?> 


**guest header**
<?php 
include_once("pnav.php");
?> 


**footer**
<?php 
include_once("footer.php");
?> 
