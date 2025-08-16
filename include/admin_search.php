<?php
session_start();

include_once "config.php";

$outgoing_id = $_SESSION['admin_id'];
$searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);
$output = "";
$sql = mysqli_query($conn, "SELECT * FROM users WHERE NOT user_id = {$outgoing_id} AND (name LIKE '%{$searchTerm}%' OR email LIKE '%{$searchTerm}%')");
if (mysqli_num_rows($sql) > 0) {
    include "admin_data.php";
} else {
    $output .= "No email found related to your search";
}
echo $output;

?>