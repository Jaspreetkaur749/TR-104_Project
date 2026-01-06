<?php 
include "../header.php"; 
include "../config.php";

if (!isset($_GET['class_id']) || !isset($_GET['date'])) {
    header("Location: index.php");
    exit;
}

$class_id = $_GET['class_id'];
$date = $_GET['date'];

// Fetch Class Name
$class_query = $conn->query("SELECT class_name FROM classes WHERE id = '$class_id'");
$class_name = $class_query->fetch_assoc()['class_name'];

// Handle Form Submission
if (isset($_POST['save_attendance'])) {
    $status_array = $_POST['status']; // Array of student_id => status

    foreach ($status_array as $student_id => $status) {
        // Check if record exists
        $check = $conn->query("SELECT id FROM attendance WHERE student_id='$student_id' AND attendance_date='$date' AND class_id='$class_id'");
        
        if ($check->num_rows > 0) {
            // Update
            $conn->query("UPDATE attendance SET status='$status' WHERE student_id='$student_id' AND attendance_date='$date' AND class_id='$class_id'");
        } else {
            // Insert
            $conn->query("INSERT INTO attendance (student_id, class_id, attendance_date, status) VALUES ('$student_id', '$class_id', '$date', '$status')");
        }
    }
    echo "<script>alert('Attendance Saved Successfully!'); window.location.href='index.php';</script>";
}

// Fetch Students
$students = $conn->query("SELECT * FROM students WHERE class = '$class_id'");
?>

<div id="layoutSidenav">
    <?php include "../sidebar.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                
                <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                    <h1 class="fw-bold text-primary">📝 Mark Attendance</h1>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light fw-bold">
                        Class: <span class="text-primary"><?php echo $class_name; ?></span> | 
                        Date: <span class="text-primary"><?php echo $date; ?></span>
                    </div>
                    <div class="card-body">
                        
                        <form method="post" action="">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Student ID</th>
                                            <th>Name</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if ($students->num_rows > 0) {
                                            while ($row = $students->fetch_assoc()) {
                                                // Check existing status
                                                $sid = $row['id'];
                                                $existing = $conn->query("SELECT status FROM attendance WHERE student_id='$sid' AND attendance_date='$date' AND class_id='$class_id'");
                                                $current_status = ($existing->num_rows > 0) ? $existing->fetch_assoc()['status'] : 'present';
                                        ?>
                                        <tr>
                                            <td><?php echo $row['student_id']; ?></td>
                                            <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    
                                                    <input type="radio" class="btn-check" name="status[<?php echo $sid; ?>]" id="p_<?php echo $sid; ?>" value="present" <?php echo ($current_status == 'present') ? 'checked' : ''; ?>>
                                                    <label class="btn btn-outline-success" for="p_<?php echo $sid; ?>">Present</label>

                                                    <input type="radio" class="btn-check" name="status[<?php echo $sid; ?>]" id="a_<?php echo $sid; ?>" value="absent" <?php echo ($current_status == 'absent') ? 'checked' : ''; ?>>
                                                    <label class="btn btn-outline-danger" for="a_<?php echo $sid; ?>">Absent</label>

                                                    <input type="radio" class="btn-check" name="status[<?php echo $sid; ?>]" id="l_<?php echo $sid; ?>" value="late" <?php echo ($current_status == 'late') ? 'checked' : ''; ?>>
                                                    <label class="btn btn-outline-warning" for="l_<?php echo $sid; ?>">Late</label>

                                                    <input type="radio" class="btn-check" name="status[<?php echo $sid; ?>]" id="e_<?php echo $sid; ?>" value="excused" <?php echo ($current_status == 'excused') ? 'checked' : ''; ?>>
                                                    <label class="btn btn-outline-info" for="e_<?php echo $sid; ?>">Excused</label>

                                                </div>
                                            </td>
                                        </tr>
                                        <?php 
                                            }
                                        } else {
                                            echo "<tr><td colspan='3' class='text-center text-muted'>No students found in this class.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" name="save_attendance" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-save me-2"></i>Save Attendance
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </main>
        <?php include "../footer.php"; ?>
    </div>
</div>
