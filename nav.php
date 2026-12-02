<!-- admin and member nav bar -->

<?php 
include_once("db.php"); 
if (session_status() == PHP_SESSION_NONE) session_start();

if(!isset($_SESSION["username"])){ 
    header("Location: index.php"); 
} 
?>

<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>

<?php
$role = $_SESSION["role"];
if ($role == "member"){ 
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand">NA</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav">

      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Events
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
          <a class="dropdown-item" href="events.php">All Events</a>
          <a class="dropdown-item" href="events.php">Fitness Classes</a>
          <a class="dropdown-item" href="events.php">Youth Activities</a>
          <a class="dropdown-item" href="events.php">Local Events</a>
          <a class="dropdown-item" href="events.php">Book a Room</a>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="mybookings.php">Bookings</a>
      </li>      

      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="logout.php">Log out</a>
      </li>

    </ul>
  </div>
</nav>

<?php }
if ($role =="admin") {
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand">NA</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav">

      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Events
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
          <a class="dropdown-item" href="events.php">All Events</a>
          <a class="dropdown-item" href="events.php">Fitness Classes</a>
          <a class="dropdown-item" href="events.php">Youth Activities</a>
          <a class="dropdown-item" href="events.php">Local Events</a>
          <a class="dropdown-item" href="events.php">Book a Room</a>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="createevent.php">Create New Event</a>
      </li>      

      <li class="nav-item">
        <a class="nav-link" href="admin.php">Admin Portal</a>
      </li>      

      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="logout.php">Log out</a>
      </li>

    </ul>
  </div>
</nav>

<?php
}
?>


<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

<!-- <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Logo</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav">

      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Events
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
          <a class="dropdown-item" href="events.php">All Events</a>
          <a class="dropdown-item" href="events.php">Fitness Classes</a>
          <a class="dropdown-item" href="events.php">Youth Activities</a>
          <a class="dropdown-item" href="events.php">Local Events</a>
          <a class="dropdown-item" href="events.php">Book a Room</a>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="mybookings.php">Bookings</a>
      </li>      

      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="logout.php">Log out</a>
      </li>

    </ul>
  </div>
</nav> -->