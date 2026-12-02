<!-- member and admin dashboard -->

<?php 
include_once("nav.php");

if(!isset($_SESSION["username"])){ 
    header("Location: dashboard.php"); 
} 
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome back to Northbridge Active, <?php echo $_SESSION["username"] ?></h1> 
    <h2>What's on this week?</h2>
    <p>............</p>
    <h2>Contact us</h2>
    <p>............</p>
    <h2>About us</h2>
    <p>...........</p>
</body>
</html>


<a href="index.php">home</a>