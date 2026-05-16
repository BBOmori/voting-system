<?php
session_start();
require_once ('db_connect.php');

$votes = $_POST['officer_votes'];
$officer_votes = $votes + 1 ;

$off_id = $_POST['officer_id'];
$user_id = $_SESSION['id'];

$update_votes = mysqli_query($conn, "update `users` set votes = '$officer_votes' where id = '$off_id'");

$update_status =  mysqli_query($conn, "update `users` set status = 1 where id = '$user_id'");

if ($update_votes && $update_status) {
    $get_officers = mysqli_query($conn, "SELECT username, photo, 	votes, id FROM `users` WHERE standard = 'officer'");
    $officers = mysqli_fetch_all($get_officers, MYSQLI_ASSOC);
    $_SESSION['officers'] = $officers;
    $_SESSION['status'] = 1;
    echo '<script>
    alert ("You Did Your Best!!!");
    window.location = "../mains/dashboard.php";
    </script>';
    exit;

}else {
    echo '<script>
    alert ("Try Again, It Matters!!");
    window.location = "../mains/dashboard.php";
    </script>';
    exit;
}


?>