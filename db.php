<?php 
$host = "localhost"; ## localhost 
$db = "NorthbridgeDB"; ## cert 
$user = "chloe"; // root 
$pass = "test1234"; // "" 

$conn = new mysqli($host,$user,$pass,$db); 

if($conn->connect_error){ 
    die("Connection failed: ".$conn->$connect_error); 
} 
// else
//     print "connection successful";
?> 