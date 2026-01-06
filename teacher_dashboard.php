<?php 
include "header.php"; 
include "config.php";
// Check if user is logged in and is a teacher
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

$teacher_code = $_SESSION['user_id']; // This is the string ID (e.g. T1)

// Get Teacher's Classes
$class_count = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM classes WHERE teacher_code = ?");
$stmt->bind_param("s", $teacher_code);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $class_count = $row['count'];
}

// Get Students in Teacher's Classes
// We need to join students with classes to filter by teacher_code
$student_count = 0;
$stmt_stud = $conn->prepare("
    SELECT COUNT(s.id) as count 
    FROM students s
    JOIN classes c ON s.class = c.id
    WHERE c.teacher_code = ?
");
$stmt_stud->bind_param("s", $teacher_code);
$stmt_stud->execute();
$res_stud = $stmt_stud->get_result();
if ($row_stud = $res_stud->fetch_assoc()) {
    $student_count = $row_stud['count'];
}
?>

<div id="layoutSidenav">
    <?php include "sidebar.php"; ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Teacher Dashboard</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></li>
                </ol>
                
                <?php display_session_message(); ?>

                <div class="row">
    <!-- My Classes Card -->
    <div class="col-xl-6 col-md-6">
        <div class="card mb-4 shadow" style="background-color:#1E3A8A; color:white;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="h3 mb-0"><?php echo $class_count; ?></div>
                        <div>My Classes</div>
                    </div>
                    <i class="fas fa-chalkboard fa-2x opacity-50"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between" style="color:white;">
                <a class="small text-white stretched-link" href="classes/index.php">View Classes</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <!-- My Students Card -->
    <div class="col-xl-6 col-md-6">
        <div class="card mb-4 shadow" style="background-color:#1E3A8A; color:white;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="h3 mb-0"><?php echo $student_count; ?></div>
                        <div>My Students</div>
                    </div>
                    <i class="fas fa-user-graduate fa-2x opacity-50"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between" style="color:white;">
                <a class="small text-white stretched-link" href="students/index.php">View Students</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>


                <!-- Detailed Tables Section -->
                <div class="row">
                    <!-- My Classes Table -->
                    <div class="col-xl-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-white">
                                <i class="fas fa-chalkboard me-1 text-primary"></i>
                                <strong>My Assigned Classes</strong>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Class Name</th>
                                                <th>Room</th>
                                                <th>Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $stmt_c = $conn->prepare("SELECT * FROM classes WHERE teacher_code = ? LIMIT 5");
                                            $stmt_c->bind_param("s", $teacher_code);
                                            $stmt_c->execute();
                                            $res_c = $stmt_c->get_result();
                                            if ($res_c->num_rows > 0) {
                                                while ($row = $res_c->fetch_assoc()) {
                                                    echo "<tr>
                                                        <td>{$row['class_name']}</td>
                                                        <td>{$row['room_number']}</td>
                                                        <td>" . date('h:i A', strtotime($row['class_start'])) . "</td>
                                                    </tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='3' class='text-center text-muted'>No classes assigned.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-white text-center">
                                <a href="classes/index.php" class="small text-primary text-decoration-none">View All Classes</a>
                            </div>
                        </div>
                    </div>

                    <!-- My Students Table -->
                    <div class="col-xl-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-white">
                                <i class="fas fa-user-graduate me-1 text-success"></i>
                                <strong>Recent Students</strong>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Class</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $stmt_s = $conn->prepare("
                                                SELECT s.id, s.first_name, s.last_name, c.class_name 
                                                FROM students s
                                                JOIN classes c ON s.class = c.id
                                                WHERE c.teacher_code = ? 
                                                ORDER BY s.id DESC LIMIT 5
                                            ");
                                            $stmt_s->bind_param("s", $teacher_code);
                                            $stmt_s->execute();
                                            $res_s = $stmt_s->get_result();
                                            if ($res_s->num_rows > 0) {
                                                while ($row = $res_s->fetch_assoc()) {
                                                    echo "<tr>
                                                        <td>{$row['first_name']} {$row['last_name']}</td>
                                                        <td>{$row['class_name']}</td>
                                                        <td><a href='students/view-student.php?id={$row['id']}' class='btn btn-sm btn-outline-info'><i class='fas fa-eye'></i></a></td>
                                                    </tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='3' class='text-center text-muted'>No students found.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-white text-center">
                                <a href="students/index.php" class="small text-success text-decoration-none">View All Students</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
        <?php include "footer.php"; ?>
    </div>
</div>
