<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "DELETE FROM movies WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Movie deleted successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Error: " . mysqli_error($conn);
        $_SESSION['msg_type'] = "error";
    }
    
    header("location: index.php");
    exit();
}
?>