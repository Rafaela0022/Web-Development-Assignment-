<?php 
 session_start();

include 'registrationConfig.php';
include 'functions.php';



if($_SERVER["REQUEST_METHOD"] === "POST"){

    //Get data
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['userpassword'];
    $role_id = (int)$_POST['role_id'];
    $secretCode = trim($_POST['secretcode']);

    //Check empty spaces
    if(is_empty_registration($username, $email, $password, $secretCode)){
        $_SESSION['message'] = "All fields are required.";
        
    } 
    //Check registration code
    elseif(!valid_registration_code($role_id, $secretCode)) {
            $_SESSION['message'] = "Invalid registration code for the selected role.";

        }
        //Check valid email 
        elseif(!valid_email($email)) {
            $_SESSION['message'] = "Please enter a valid email address.";
           
        }
        elseif(!strong_password($password)){
                $_SESSION['message'] = "Password is too weak. It must contain uppercase, lowercase, numbers, symbols and not be too common.";
            
                }
                 
                else {
                    //Hashed password
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    //Check if there's already email / user
                    $stmt = $conn->prepare("SELECT id FROM registrations WHERE username = ? OR email = ?");
                    $stmt->bind_param("ss", $username, $email);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if($result->num_rows > 0){
                        $_SESSION['message'] = "Username or email already taken.";
                        
                        
                    } 
                    else {
                        //Insert into database
                        $stmt = $conn->prepare("INSERT INTO registrations (username, email, userpassword, role_id, secretcode) VALUES (?, ?, ?, ?, ?)");
                        $stmt->bind_param("sssis", $username, $email, $hashedPassword, $role_id, $secretCode);

                        if($stmt->execute()){
                            header("Location: registration_confirmed.php");
                            exit;
                        } else {
                            $_SESSION['message'] = "Database error: " . $stmt->error;
                        
                    }
                  
                }
               
               
            
                
                
            }

            header("Location: registration.php");
    exit();
}

            //Messages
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
    <link rel="stylesheet" href="registration.css">
    <title>Registration Page | CyberTech University</title>
</head>
<body>

<div class="container">
 <div class="container-box">

    <form action="registration.php" method="post">

        <h1 id="registration-header">Registration</h1>

        <p id="fill-up-registration-form-message">Fill up the registration form below:</p>

        <!--Error messages-->
        <?php if(!empty($message)): ?>
            <p class="error "><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

    <!--Registration form-->
        <div class="form-columns">

            <div class="column">
                <label for="username" >Username</label>
                <input type="text" name="username" id="username" class="input-box" required>

                <label for="userpassword">Password</label>
                <input type="password" name="userpassword" id="userpassword" class="input-box" required>
            </div>

            <div class="column">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="input-box" required>
            
                <label for="secretcode">Registration Code</label>
                <input type="text" name="secretcode" id="secretcode" class="input-box" required>
            </div>

        </div>

        <div class="role">

            <label for="role_id">Choose role:</label>

            <select name="role_id" id="role_id" class="input-box" required> 
                <option value="1">Student</option>
                <option value="2">Professor</option>
            </select>

        </div>

        <input type="submit" id="registration-button" value="Sign Up">

        <p class="log-in-link">Already have an account? <a href="login.php">Login Here</a></p>
        
    </form>

</div>
</div>

</body>
</html>