<?php
session_start();
include_once "config.php";
// $outgoing_id = $_SESSION['Admin'];
$sql = mysqli_query($conn, "SELECT * FROM users ");
$output = "";

if (mysqli_num_rows($sql) == 0) {
    $output .= "No users are available to chat";
} elseif (mysqli_num_rows($sql) > 0) {
    include "admin_data.php";
}
echo $output;

?>