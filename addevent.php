<!-- adds event from createevent.php to database -->

<?php
include_once 'db.php';
    $name = $_POST["txtname"];
    $activity = $_POST["txtact"];    
    $room = $_POST["txtroom"];
    $desc = $_POST["txtdesc"];
    $date = $_POST["txtdate"];
    $timestart = $_POST["txtstart"];
    $timeend = $_POST["txtend"];
    $cap = $_POST["txtcap"];

    $stmt = $conn->prepare("INSERT INTO tblevent(eventname,activityid,roomid,description,date,starttime,endtime,capacity) values (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss",$name,$activity,$room,$desc,$date,$timestart,$timeend,$cap);

    $stmt->execute();
    $stmt->close();

    header ("Location: index.php");
?> 
<script>
    alert("event added")
</script>