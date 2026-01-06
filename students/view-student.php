<?php 
include "../header.php"; 
include "../config.php";

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// RBAC: If Teacher, ensure student belongs to their class
if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher') {
    $teacher_code = $_SESSION['user_id'];
    $stmt = $conn->prepare("
        SELECT s.*, c.class_name, t.first_name as t_fname, t.last_name as t_lname
        FROM students s
        JOIN classes c ON s.class = c.id
        LEFT JOIN teachers t ON c.teacher_code = t.teacher_code
        WHERE s.id = ? AND c.teacher_code = ?
    ");
    $stmt->bind_param("is", $id, $teacher_code);
} else {
    // Admin can view any student
    $stmt = $conn->prepare("
        SELECT s.*, c.class_name, t.first_name as t_fname, t.last_name as t_lname
        FROM students s
        LEFT JOIN classes c ON s.class = c.id
        LEFT JOIN teachers t ON c.teacher_code = t.teacher_code
        WHERE s.id = ?
    ");
    $stmt->bind_param("i", $id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Student not found or access denied.</div></div>";
    include "../footer.php";
    exit;
}

$student = $result->fetch_assoc();
$photo = $student['photo'] ? "../uploads/students/" . $student['photo'] : "../assets/no-image.png";
?>

<div id="layoutSidenav">
    <?php include "../sidebar.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                    <h1 class="fw-bold text-primary">Student Profile</h1>
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>

                <div class="row">
                    <!-- Profile Card -->
                    <div class="col-xl-4">
                        <div class="card mb-4 mb-xl-0 shadow-sm">
                            <div class="card-header bg-primary text-white">Profile Picture</div>
                            <div class="card-body text-center">
                                <img class="img-account-profile rounded-circle mb-2" src="<?php echo $photo; ?>" alt="Student Photo" style="width: 150px; height: 150px; object-fit: cover;">
                                <h5 class="fw-bold mt-3"><?php echo $student['first_name'] . " " . $student['last_name']; ?></h5>
                                <p class="text-muted mb-1"><?php echo $student['student_id']; ?></p>
                                <span class="badge <?php echo $student['status'] == 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo ucfirst($student['status']); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Details Card -->
                    <div class="col-xl-8">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">Student Details</div>
                            <div class="card-body">
                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">First Name</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $student['first_name']; ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Last Name</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $student['last_name']; ?></div>
                                    </div>
                                </div>

                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Class</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $student['class_name'] ?? 'N/A'; ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Assigned Teacher</label>
                                        <div class="form-control-plaintext border-bottom">
                                            <?php echo (isset($student['t_fname']) && $student['t_fname']) ? $student['t_fname'] . " " . $student['t_lname'] : 'N/A'; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Date of Birth</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $student['dob']; ?></div>
                                    </div>

                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Email Address</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $student['email']; ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Phone Number</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $student['phone']; ?></div>
                                    </div>
                                </div>

                                <div class="row gx-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Gender</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo ucfirst($student['gender']); ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold">Address</label>
                                        <div class="form-control-plaintext border-bottom"><?php echo $student['address']; ?></div>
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
