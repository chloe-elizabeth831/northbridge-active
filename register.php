<!-- register page -->

<?php 
session_start(); 
require_once("db.php"); 

if(isset($_SESSION["username"])){ 
  header("Location: index.php"); 
} 
?> 

 

<!DOCTYPE html> 

<html lang="en"> 

<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Register</title> 
    <style> 
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f0f8ff; 
            color: #333; 
            margin: 0; 
            padding: 0; 
        } 
        .container { 
            width: 100%; 
            max-width: 400px; 
            margin: 50px auto; 
            padding: 20px; 
            background-color: #fff; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
            border-radius: 8px; 
        } 
        h2 { 
            text-align: center; 
            color: #0a3816; 
        } 
        .message { 
            color: red; 
            text-align: center; 
            font-weight: bold; 
        } 
        label { 
            display: block; 
            margin: 10px 0 5px; 
            font-size: 16px; 
        } 
        input[type="text"], [type="email"], input[type="password"] { 
            width: 95%; 
            padding: 10px; 
            margin: 5px 0 15px 0; 
            border: 2px solid #309e48; 
            border-radius: 4px; 
            font-size: 16px; 
        } 
        input[type="submit"] { 
            width: 100%; 
            padding: 10px; 
            background-color: #26ac62; 
            color: white; 
            font-size: 16px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        } 
        input[type="submit"]:hover { 
            background-color: #289e59; 
        } 
        p { 
            text-align: center; 
        } 
        a { 
            color: #1d7530; 
            text-decoration: none; 
        } 
        a:hover { 
            text-decoration: underline; 
        } 
    </style> 
</head> 
<body> 
    <div class="container"> 
        <h2>Register</h2> 
        <form method="POST"> 
            <?php 
            if (isset($_SESSION["message"])): 
            ?> 

                <div class="message"> 
                    <p><?php echo $_SESSION["message"]; ?></p> 
                </div> 
                
                <?php unset($_SESSION["message"]); ?> 

            <?php endif; ?> 
            <label for="name">First name:</label> 
            <input type="text" name="txtfname" required> 

            <label for="name">Last name:</label> 
            <input type="text" name="txtlname" required> 

            <!-- <label for="name">Date of birth:</label> 
            <input type="date" name="txtdob" required>  -->

            <label for="name">Username:</label> 
            <input type="text" name="txtusername" required> 

            <label for="name">Email:</label> 
            <input type="email" name="txtemail" required> 

            <label for="name">Password:</label> 
            <input type="password" name="txtpass" required> 

            <label for="name">Confirm password:</label> 
            <input type="password" name="txtcpass" required> 

            <input type="submit" name="btnsubmit" value="Register"> 
        </form> 
        <p>Already have an account? <a href="login.php">Login</a></p> 
        <p><a href="dashboard.php">Go back</a></p>
    </div> 
</body> 
</html> 

<?php 

if($_SERVER["REQUEST_METHOD"] === "POST"){ 
    $fname =  $_POST["txtfname"]; 
    $lname =  $_POST["txtlname"]; 
    $dob =  $_POST["txtdob"]; 
    $username =  $_POST["txtusername"]; 
    $email = $_POST["txtemail"];
    $pass = $_POST["txtpass"]; 
    $cpass = $_POST["txtcpass"]; 
    $role = "member";

    //prepared statement with parameters and the password is hashed when inserting into db
    if($pass == $cpass){ 
        $stmt = $conn->prepare("INSERT INTO tbluser (fname,lname,username,email,password,role) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("ssssss",$fname,$lname,$username,$email,md5($pass),$role);

        if($stmt->execute()){
            $stmt->close(); 
            $_SESSION["message"] = "Registration successful!"; 
            header("Location: login.php"); 
        } 
        else{ 
            $_SESSION["message"] = "Error in database"; 
        } 
    } 
    else{ 
        $_SESSION["message"] = "Passwords do not match"; 
    } 
} 

?> 

<!-- 
tblusers SQL Command 
CREATE TABLE tbluser( 
id INT AUTO_INCREMENT PRIMARY KEY, 
username text NOT NULL, 
password text NOT NULL 
); --> 