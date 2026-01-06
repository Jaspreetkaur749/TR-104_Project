<?php
include "../header.php";
include "../config.php";
session_start();

if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Access denied!'); window.location='index.php';</script>";
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>window.location='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);

$result = $conn->prepare("SELECT * FROM notices WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$res = $result->get_result();

if ($res->num_rows === 0) {
    echo "<script>alert('Notice not found!'); window.location='index.php';</script>";
    exit;
}

$data = $res->fetch_assoc();

if (isset($_POST['update_notice'])) {
    $title = trim($_POST['title']);
    $notice_text = trim($_POST['notice_text']);
    $notice_date = trim($_POST['notice_date']);

    $stmt = $conn->prepare("UPDATE notices SET title = ?, notice_text = ?, notice_date = ? WHERE id = ?");
    $stmt->bind_param("sssi", $title, $notice_text, $notice_date, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Notice Updated Successfully!'); window.location='index.php';</script>";
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error Updating Notice: " . $conn->error . "</div>";
    }
}
?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold text-primary">✏️ Update Notice</h1>
            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Back to Notices
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="index.php">Notice</a></li>
            <li class="breadcrumb-item active">Update Notice</li>
        </ol>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Edit Notice Details</h5>
            </div>
            <div class="card-body p-4">
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Notice Title</label>
                        <input type="text" name="title" id="title" class="form-control form-control-lg" value="<?= htmlspecialchars($data['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="notice_text" class="form-label fw-semibold">Notice Description</label>
                        <textarea name="notice_text" id="notice_text" class="form-control form-control-lg" rows="6" required><?= htmlspecialchars($data['notice_text']); ?></textarea>
                    </div>
                    <div class="mb-3 col-md-4 p-0">
                        <label for="notice_date" class="form-label fw-semibold">Notice Date</label>
                        <input type="date" name="notice_date" id="notice_date" class="form-control form-control-lg" value="<?= htmlspecialchars($data['notice_date']); ?>" required>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" name="update_notice" class="btn btn-primary btn-lg px-4">Update Notice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include "../footer.php"; ?>
</div>
</div>
