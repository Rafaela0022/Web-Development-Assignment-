<?php 

session_start();

include 'registrationConfig.php';
include 'functions.php';

//If user is already logged in (Session id exists), redirect them to the dashboard
if(isset($_SESSION['id'])){
    header("Location: dashboard.php");
    exit;
}


//Check if the form was submitted with POST method
if($_SERVER["REQUEST_METHOD"] === "POST"){

    $username = trim($_POST['username']);
    $password = trim($_POST['userpassword']);



    $stmt = $conn -> prepare( "SELECT id, username, userpassword, role_id
                                FROM registrations
                                WHERE username = ?");

   //Bind the username parameter and execute query
    $stmt -> bind_param("s", $username);
    $stmt -> execute();
    $result = $stmt -> get_result();
     
    //Check if exactly one userwas found with that username
    if($result -> num_rows === 1){
        $user = $result -> fetch_assoc();
         //Verify password
        if(password_verify($password, $user['userpassword'])){

        //SESSION
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = $user['role_id'];


        header("Location: dashboard.php");
        exit;

    }

   
}

    //If login failed, redirect to login page
    $_SESSION['message'] = "Wrong username or password";
    header("Location: login.php");
    exit();
}

//Messages -Check if there is a pending error message to display
$message = "";
if(isset($_SESSION['message'])){
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Login Page | CyberTech University</title>
</head>

<body>

<div class="container">
<div class= "container-box">
    
<form method="post">
    <h2 id="login-header">Login</h2>

    <div class="input-box">
    <label for="username">Username:</label><br>
    <input type="text" name="username" id="username" required ><br><br>
    </div>

    <div class="input-box">
    <label for="password">Password:</label><br>
    <input type="password" name="userpassword" id="password" required><br><br>
    </div>


    <?php if(!empty($message)): ?>
        <p class="error">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

   <button id="login-button" type="submit">Log in</button>


    <div class="register-link">
        <p>Don't have an account? <a href="registration.php"> Register </a></p>
    
        
    </div>



</form>
</div>
    </div>






</body>
</html> 




