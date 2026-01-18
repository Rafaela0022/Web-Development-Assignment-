<?php


//Initialize the session to access existing session data
session_start();

//Deletes the session file stored on the server and logging out the user
session_destroy();


//redirect the user back to login page immediately
header("Location: login.php");

//Call exit to stop script execution
exit;

?>

