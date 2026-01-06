<?php
include "../config.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM contact_messages WHERE id='$id'";
    if($conn->query($sql)){
        echo "<script>window.location='index.php';</script>";
    } else {
        echo "<script>alert('Delete failed!'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
