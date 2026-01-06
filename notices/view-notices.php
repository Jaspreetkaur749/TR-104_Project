<?php
include "../header.php";
include "../config.php";
session_start();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>window.location='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM notices WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Notice not found.</div></div>";
    include "../footer.php";
    exit;
}

$notice = $res->fetch_assoc();
?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold text-primary">Notice Details</h1>
            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>

        <div class="row">
            <div class="col-xl-4">
                <div class="card mb-4 mb-xl-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-bullhorn me-1"></i>Notice Overview
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <span style="font-size: 4rem; color: #0d6efd;">📢</span>
                        </div>
                        <h5 class="fw-bold mt-2 text-primary"><?= $notice['title']; ?></h5>
                        <p class="text-muted mb-2">
                            <i class="bi bi-calendar2-week me-1"></i>
                            <?= date('M d, Y', strtotime($notice['notice_date'])); ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-file-alt me-1"></i>Notice Content
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="small mb-1 fw-bold">Title</label>
                            <div class="form-control-plaintext border-bottom"><?= $notice['title']; ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1 fw-bold">Date</label>
                            <div class="form-control-plaintext border-bottom"><?= $notice['notice_date']; ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1 fw-bold">Description</label>
                            <div class="form-control-plaintext" style="white-space: pre-line; min-height: 150px; border-bottom: 1px solid #dee2e6; padding: 10px; background-color: #f8f9fa; border-radius: 5px;">
                                <?= $notice['notice_text']; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
<?php include "../footer.php"; ?>
</div>
</div>
