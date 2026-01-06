<?php
include "../header.php";
include "../config.php";

session_start();

// Check user role - only admin can add
if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Access denied!'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['add_notice'])) {
    $title = trim($_POST['title']);
    $notice_text = trim($_POST['notice_text']);
    $notice_date = trim($_POST['notice_date']);

    $stmt = $conn->prepare("INSERT INTO notices (title, notice_text, notice_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $notice_text, $notice_date);

    if ($stmt->execute()) {
        echo "<script>alert('Notice Added Successfully!'); window.location='index.php';</script>";
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error Adding Notice: " . $conn->error . "</div>";
    }
}
?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold text-primary">➕ Add Notice</h1>
            <a href="index.php" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i> Back to Notices</a>
        </div>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="index.php">Notice</a></li>
            <li class="breadcrumb-item active">Add Notice</li>
        </ol>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Notice Details</h5>
            </div>
            <div class="card-body p-4">
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Notice Title</label>
                        <input type="text" name="title" id="title" class="form-control form-control-lg" placeholder="Enter notice title" required>
                    </div>
                    <div class="mb-3">
                        <label for="notice_text" class="form-label fw-semibold">Notice Description</label>
                        <textarea name="notice_text" id="notice_text" class="form-control form-control-lg" rows="6" placeholder="Write full notice text here..." required></textarea>
                    </div>
                    <div class="mb-3 col-md-4 p-0">
                        <label for="notice_date" class="form-label fw-semibold">Notice Date</label>
                        <input type="date" name="notice_date" id="notice_date" class="form-control form-control-lg" required>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" name="add_notice" class="btn btn-primary btn-lg px-4">Add Notice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<?php include "../footer.php"; ?>
</div>
</div>
