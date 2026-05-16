<?php

require_once "db_connect.php";
session_start();

$email = trim($_POST['email']);
$password = trim($_POST['password']);
$std = $_POST['std'];

$sql = "SELECT * FROM `users` WHERE email = '$email' && password = '$password' && standard = '$std'";
$result = mysqli_query($conn, $sql);
// Officers details from database sign in
if (mysqli_num_rows($result)>0) {
    $sql = "SELECT username, photo, votes, id FROM `users` WHERE standard = 'officer'";
    $resultofficer = mysqli_query($conn, $sql);
    if (mysqli_num_rows($resultofficer)>0) {
        $officers = mysqli_fetch_all($resultofficer, MYSQLI_ASSOC);
        $_SESSION['officers'] = $officers;
    }
    // voter details from database for sign in
    $data = mysqli_fetch_array($result);
    $_SESSION['id'] = $data['id'];
    $_SESSION['status'] = $data['status'];
    $_SESSION['data'] = $data;

    echo '<script>
    window.location = "../mains/dashboard.php";
    </script>';
    exit;

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

}else {
    echo '<script>
    alert("User details lost.");
    window.location = "../";
    </script>';
    exit;
}

?>