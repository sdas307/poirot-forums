<?php
//Start session
session_start();

//Connect to database
require_once 'db.php';

//Get data from the form
$username = $_POST['username'];
$password = $_POST['password'];

//Basic Validation
if (empty($username) || empty($password))
{
    //Redirect back with Error
    header("Location: register.php?=emptyfields");
    exit();
}
else
{
    //Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
}

//Prepare SQL query to insert data
$sql = "INSERT INTO profiles (username, password) VALUES (?, ?)";
$stmt = mysqli_stmt_init($conn);

if (!mysqli_stmt_prepare($stmt, $sql))
{
    echo "SQL Statement Failed.";
    exit();
}
else
{
    //Bind parameters
    mysqli_stmt_bind_param($stmt, "ss", $username, $hashed_password);

    //Execute statement
    mysqli_stmt_execute($stmt);

    //Redirect on success or failure
    header("Location: login.php?signup=success");
    exit();
}