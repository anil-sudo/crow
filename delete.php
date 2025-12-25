<?php
include 'phpconnection.php';

// Check if id is passed
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM student WHERE id=$id";

    if($conn->query($sql)){
        // Successfully deleted, redirect back to list
        header("Location: admin.php");
        exit();
    } else {
        echo "Failed to delete user";
    }
} else {
    // No ID provided
    echo "No user ID specified";
}
?>
