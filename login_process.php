<?php

session_start();
require_once 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

if (empty($username) || empty($password))
{
    //Redirect back with Error
    header("Location: login.php?error=emptyfields");
    exit();
}
else
{
    $sql = "SELECT * FROM profiles WHERE username = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql))
    {
        echo "SQL Statement Failed.";
        exit();
    }
    else
    {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        //Get the result
        $result = mysqli_stmt_get_result($stmt);

        //Check if user exists
        if (!$row = mysqli_fetch_assoc($result))
        {
            //User does not exist
            header("Location: login.php?error=nouserfound");
        }
        else
        {
            //User exists, now verify the password
            if (password_verify($password, $row['password']))
            {
                //Password is correct, start the session
                $_SESSION['user'] = $row; //Store user data in session

                //Redirect to the main page
                header("Location: index.php?login=success");
                exit();
            }
            else
            {
                //Password is incorrect
                header("Location: login.php?error=wrongpassword");
                exit();
            }
        }
    }
}

//The following have been implemented

//Lookup user from DB based on username

//Verify password (use password_verify with passwor_hash)

//Set session variables if login is successful
//Redirect to index.php or show error