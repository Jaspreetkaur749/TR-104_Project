<?php
include "../header.php";
include "../config.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM admins WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if (!$admin) {
    $_SESSION['error'] = "Admin not found.";
    header("Location: index.php");
    exit;
}

if (isset($_POST['update_admin'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check if email taken by another admin
    $check = $conn->prepare("SELECT id FROM admins WHERE email = ? AND id != ?");
    $check->bind_param("si", $email, $id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
         $_SESSION['error'] = "Email already exists.";
    } else {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE admins SET name=?, email=?, password=? WHERE id=?");
            $update->bind_param("sssi", $name, $email, $hashed, $id);
        } else {
            $update = $conn->prepare("UPDATE admins SET name=?, email=? WHERE id=?");
            $update->bind_param("ssi", $name, $email, $id);
        }

        if ($update->execute()) {
            $_SESSION['success'] = "Admin updated successfully.";
            echo "<script>window.location.href='index.php';</script>"; // Using JS redirect to ensure easy flow, or header
             // header("Location: index.php"); exit; 
             // Using buffer-safe method if headers already sent by header.php include
             exit;
        } else {
            $_SESSION['error'] = "Update failed.";
        }
    }
}

?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">Edit Admin</h1>
             <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Users
            </a>
        </div>

        <?php display_session_message(); ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-user-shield me-1"></i> Admin Details
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($admin['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (Leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    
                    <button type="submit" name="update_admin" class="btn btn-primary">Update Admin</button>
                </form>
            </div>
        </div>

    </div>
</main>

<?php include "../footer.php"; ?>
