<?php
session_start();
include("../admin/connect.php");

if(!isset($_GET['id'])){
    die("No book selected!");
}

$id = $_GET['id'];

// Update status to inactive
$update = "UPDATE books SET status='inactive' WHERE id='$id'";

if(mysqli_query($conn, $update)){
    header("Location: view-book.php");
    exit();
} else {
    die("Error updating book: " . mysqli_error($conn));
}
?>