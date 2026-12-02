<!-- public nav page -->

<?php 
if (session_status() == PHP_SESSION_NONE) session_start();

if(isset($_SESSION["username"])){ 
    header("Location: index.php"); 
} 

?>

<ul> 
    <a>NA<a>
    <!-- <a href="dashboard.php">Home</a> -->
    <a href="register.php">Register/Login</a>
</ul>