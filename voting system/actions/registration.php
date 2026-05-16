<?php

require_once ('db_connect.php');
session_start();

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$phone_number = trim($_POST['phone_number']);
$password = trim($_POST['password']);
$confirm_password = trim($_POST['confirm_password']);
$photo = $_FILES['photo']['name'];
$photo_tmp = $_FILES['photo']['tmp_name'];
$std = $_POST['std'];



if ($username === '' || $email === '' || $phone_number === '' || $password === '' || $confirm_password === '' || $photo === '' || $std  === '') {
    echo '<script>
    alert ("All Fields Are Required.");
    window.location = "../mains/register.php";
    </script>';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo '<script>
    alert ("Enter a valid email.");
    window.location = "../mains/register.php";
    </script>';
    exit;
}
if (!ctype_digit($phone_number) || strlen($phone_number) !== 11) {
    echo '<script>
    alert ("Phone Number can not be more or less than 11 digits.");
    window.location = "../mains/register.php";
    </script>';
    exit;
}

if(strlen ($password) <6 ) {
    echo '<script>
    alert ("Password must be at least 6 characters long.");
    window.location = "../mains/register.php";
    </script>';
    exit;
}

if ($password !== $confirm_password) { 
    echo '<script>
    alert ("Password not on form.");
    window.location = "../mains/register.php";
    </script>';
    exit;
}
$upload_path = "../uploads/" .basename($photo);
if (!move_uploaded_file($photo_tmp, $upload_path)) {
    echo '<script>
    alert("Photo upload failed.");
    window.location = "../mains/register.php";
    </script>';
    exit;

}else {
        // insert into database
    $sql = "INSERT INTO `users` (username, email, phone_number, password, photo, standard, status, votes) VALUES ('$username', '$email', '$phone_number', '$password', '$photo', '$std',0,0)";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo '<script>
        alert ("registration successful.");
        window.location = "../index.php";
        </script>';
        exit;
    } else {
        echo '<script>
        alert ("Registration failed: ' . mysqli_error($conn) . '");
        window.location = "../mains/register.php";
        </script>';
        exit;
    }

}


?>