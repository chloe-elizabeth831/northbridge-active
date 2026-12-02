<!-- admin portal -->

<?php 
include_once("nav.php");

// if(!isset($_SESSION["username"])){ 
//     header("Location: index.php"); 
// } 

$role = $_SESSION["role"];

if ($role == "admin"){ 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal</title>
</head>
<body>
    <h2>Manage events</h2>
    <h2>Manage bookings</h2>
    <h2>Manage accounts</h2>
    <a href="index.php">home</a>
</body>
</html>

<?php 
}
else {
    header("Location: index.php");
}
?>
