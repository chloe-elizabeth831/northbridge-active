<!-- login -->

<?php 
session_start(); 
include_once("db.php"); 

// redirects to index if logged in
if(isset($_SESSION["username"])){ 
    header("Location: index.php"); 
} 

if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    $username =  $_POST["txtname"]; 
    $pass = $_POST["txtpass"]; 

    $query = "SELECT userid,password,role FROM tbluser WHERE username = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && mysqli_num_rows($result) > 0) { 
        $row = mysqli_fetch_row($result); 
        $db_id = $row[0]; 
        $db_pass = $row[1]; 
        $db_role = $row[2];
        if (md5($pass) == $db_pass) { 
            $_SESSION["message"] = "Login successful!"; 
            $_SESSION["username"] = $username; 
            $_SESSION["role"] = $db_role;
            header("Location: index.php"); 
        } else { 
            $_SESSION["message"] = "Invalid Password"; 
        } 
    } else { 
        $_SESSION["message"] = "User not found"; 
    } 
}

?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login</title> 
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
            box-shadow: 0 4px 6px rgba(59, 6, 6, 0.1); 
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
        input[type="text"], input[type="password"] { 
            width: 95%; 
            align: center;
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
        <h2>Login</h2> 
        <form method="POST"> 
            <?php 
            if (isset($_SESSION["message"])): 
            ?> 
                <div class="message"> 
                    <p><?php echo $_SESSION["message"]; ?></p> 
                </div> 
                <?php unset($_SESSION["message"]); ?> 
            <?php endif; ?> 
            <label for="name">Username:</label> 
            <input type="text" name="txtname" required> 

            <label for="name">Password:</label> 
            <input type="password" name="txtpass" required> 

            <input type="submit" name="btnsubmit" value="Login"> 
        </form> 

        <p>Don't have an account? <a href="register.php">Register</a></p>
        <p><a href="dashboard.php">Go back</a></p>
    </div> 
</body> 
</html> 