<?php
session_start();
include '../db/dbconnect.php';

$post = htmlspecialchars( $_POST['post_text'] );
$aid = $_SESSION['aid'];

$sql = "INSERT INTO post VALUES(0, $aid, '$post', NOW(), NOW())";

if ($con->query($sql) === TRUE) {
    header("Location: ../profile.php");
} else {
    echo "Error: " . $sql . "<br>" . $con->error;
}