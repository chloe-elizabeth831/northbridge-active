<!-- profile page -->

<?php 
include_once("nav.php");
?> 



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $_SESSION["username"] ?>'s Profile</title>
</head>
<body>

<h1><?php echo $_SESSION["username"] ?>'s profile</h1>
<a href="index.php">home</a>


<?php
if ($role =="admin") {
?>

<h2>Name: </h2>
<h2>Username: </h2>
<h2>Email: </h2>
<h2>Password: </h2>

<?php
}


if ($role =="member") {
?>

<h2>Name: </h2>
<h2>Username: </h2>
<h2>Email: </h2>
<h2>Password: </h2>
<h2>My Bookings:</h2>
<h3>Upcoming</h3>
<h3>Past</h3>

<?php
}
?>

</body>
</html>