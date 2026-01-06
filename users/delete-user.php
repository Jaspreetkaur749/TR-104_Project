<?php
session_start();
include "../config.php";

if (isset($_GET['id']) && isset($_GET['role'])) {
    $id = $_GET['id'];
    $role = $_GET['role'];

    // Prevent deleting self (basic check, relying on session email/id match in future if needed)
    if ($role == 'admin' && isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id && $_SESSION['role'] == 'admin') {
        $_SESSION['error'] = "You cannot delete yourself!";
        header("Location: index.php");
        exit;
    }

    if ($role == 'admin') {
        $table = 'admins';
    } elseif ($role == 'teacher') {
        $table = 'teachers';
    } else {
         $_SESSION['error'] = "Invalid Role";
         header("Location: index.php");
         exit;
    }

    $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = ucfirst($role) . " deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete " . $role;
    }
}

header("Location: index.php");
exit;
?>
