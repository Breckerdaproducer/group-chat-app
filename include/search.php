<?php
session_start();

include_once "config.php";

$outgoing_id = $_SESSION['user_id'];
$searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);
$output = "";
$sql = mysqli_query($conn, "SELECT * FROM groups WHERE NOT id = {$outgoing_id} AND (groupName LIKE '%{$searchTerm}%' OR id LIKE '%{$searchTerm}%')");
if (mysqli_num_rows($sql) > 0) {
    include "data.php";
} else {
    $output .= "No email found related to your search";
}
echo $output;

?>