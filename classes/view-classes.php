<?php 
include "../header.php"; 
include "../config.php";

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// RBAC: If Teacher, ensure class belongs to them
if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher') {
    $teacher_code = $_SESSION['user_id'];
    $stmt = $conn->prepare("
        SELECT c.*, t.first_name as t_fname, t.last_name as t_lname
        FROM classes c
        LEFT JOIN teachers t ON c.teacher_code = t.teacher_code
        WHERE c.id = ? AND c.teacher_code = ?
    ");
    $stmt->bind_param("is", $id, $teacher_code);
} else {
    // Admin can view any class
    $stmt = $conn->prepare("
        SELECT c.*, t.first_name as t_fname, t.last_name as t_lname
        FROM classes c
        LEFT JOIN teachers t ON c.teacher_code = t.teacher_code
        WHERE c.id = ?
    ");
    $stmt->bind_param("i", $id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Class not found or access denied.</div></div>";
    include "../footer.php";
    exit;
}

$class = $result->fetch_assoc();
?>

<div id="layoutSidenav">
    <?php include "../sidebar.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                    <h1 class="fw-bold text-primary">Class Profile</h1>
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>

                <div class="row">
                    <!-- Profile Card -->
                    <div class="col-xl-4">
                        <div class="card mb-4 mb-xl-0 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-chalkboard me-1"></i>Class Overview
                            </div>
                            <div class="card-body text-center">
                                <i class="fas fa-chalkboard-teacher fa-5x text-primary mb-3 opacity-75"></i>
                                <h5 class="fw-bold mt-2"><?php echo $class['class_name']; ?></h5>
                                <p class="text-muted mb-2">Room: <?php echo $class['room_number']; ?></p>
                                <span class="badge bg-info fs-6">
                                    Strength Limit: <?php echo $class['class_strength_limit']; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Details Card -->
                    <div class="col-xl-8">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-info-circle me-1"></i>Class Details
                            </div>
                            <div class="card-body">
                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Class Name</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $class['class_name']; ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Room Number</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $class['room_number']; ?></div>
                                    </div>
                                </div>

                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Start Time</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo date('H:i', strtotime($class['class_start'])); ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">End Time</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo date('H:i', strtotime($class['class_end'])); ?></div>
                                    </div>
                                </div>

                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Class Strength Limit</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $class['class_strength_limit']; ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Assigned Teacher</label>
                                        <div class="form-control-plaintext border-bottom">
                                            <?php echo (isset($class['t_fname']) && $class['t_fname']) ? $class['t_fname'] . " " . $class['t_lname'] : 'N/A'; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Teacher Code</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $class['teacher_code']; ?></div>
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