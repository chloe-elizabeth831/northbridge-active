<!-- create new event form -->

<?php
include_once("nav.php");

$role = $_SESSION["role"];

if ($role == "admin"){ 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New event</title>
</head>
<body>
    <h1>Add new event</h1>
    <form action="addevent.php" method = "post">
    <label for="">Event Name: </label>
    <input type="text" name="txtname" id="txtname"/></br>

    <label for="">Activity: </label>
    <input type="text" name="txtact" id="txtact"/></br>

    <label for="">Room: </label>
    <input type="number" name="txtroom" id="txtroom"/></br>   

    <label for="">Description: </label>
    <input type="text" name="txtdesc" id="txtdesc"/></br>
    
    <label for="">Date: </label>
    <input type="date" name="txtdate" id="txtdate"/></br>
    
    <label for="">Start Time: </label>
    <input type="time" name="txtstart" id="txtstart"/></br>
    
    <label for="">End Time: </label>
    <input type="time" name="txtend" id="txtend"/></br>

    <label for="">Capacity: </label>
    <input type="number" name="txtcap" id="txtcap"/></br>   

    <input type="submit" value="Submit" name="btnSubmit"/></br>
    </form>
</body>
</html>

<?php
}

else{
    header("Location: index.php");
}

?>