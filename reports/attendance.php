<?php 
include "../header.php"; 
include "../config.php";

// RBAC Check
if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}

$class_id = isset($_GET['class_id']) ? $_GET['class_id'] : '';
$month_year = isset($_GET['month_year']) ? $_GET['month_year'] : date('Y-m'); // Default to current month

$students = [];
$attendance_data = [];
$days_in_month = 0;
$class_name = "";

if ($class_id && $month_year) {
    // 1. Get Class Name
    $c_res = $conn->query("SELECT class_name FROM classes WHERE id='$class_id'");
    if ($c_res->num_rows > 0) {
        $class_name = $c_res->fetch_assoc()['class_name'];
    }

    // 2. Get Days in Month
    $year = date('Y', strtotime($month_year));
    $month = date('m', strtotime($month_year));
    $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);

    // 3. Fetch Students
    $s_res = $conn->query("SELECT id, student_id, first_name, last_name FROM students WHERE class='$class_id' ORDER BY first_name ASC");
    while ($row = $s_res->fetch_assoc()) {
        $students[] = $row;
    }

    // 4. Fetch Attendance Data
    // Structure: $attendance_data[student_id][day] = status
    $start_date = "$month_year-01";
    $end_date = "$month_year-$days_in_month";
    
    $a_sql = "SELECT student_id, DAY(attendance_date) as day, status 
              FROM attendance 
              WHERE class_id='$class_id' 
              AND attendance_date BETWEEN '$start_date' AND '$end_date'";
    
    $a_res = $conn->query($a_sql);
    while ($row = $a_res->fetch_assoc()) {
        $attendance_data[$row['student_id']][$row['day']] = $row['status'];
    }
}
?>

<div id="layoutSidenav">
    <?php include "../sidebar.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4 text-primary fw-bold">📊 Monthly Attendance Report</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Reports</li>
                </ol>

                <!-- Filter Section -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body bg-light">
                        <form method="GET" class="row g-3 align-items-end">
                            
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select Class</label>
                                <select name="class_id" class="form-select" required>
                                    <option value="">-- Choose Class --</option>
                                    <?php
                                    // Fetch Classes based on Role
                                    if ($_SESSION['role'] == 'teacher') {
                                        $teacher_code = $_SESSION['user_id'];
                                        $stmt = $conn->prepare("SELECT * FROM classes WHERE teacher_code = ?");
                                        $stmt->bind_param("s", $teacher_code);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                    } else {
                                        $result = $conn->query("SELECT * FROM classes");
                                    }

                                    while ($row = $result->fetch_assoc()) {
                                        $selected = ($row['id'] == $class_id) ? 'selected' : '';
                                        echo "<option value='{$row['id']}' $selected>{$row['class_name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select Month</label>
                                <input type="month" name="month_year" class="form-control" value="<?php echo $month_year; ?>" required>
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Generate
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if ($class_id && !empty($students)): ?>
                
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            Report for: <span class="text-primary fw-bold"><?php echo $class_name; ?></span> 
                            | Month: <span class="text-primary fw-bold"><?php echo date('F Y', strtotime($month_year)); ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm table-striped table-hover text-center align-middle" style="font-size: 0.9rem;">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-start" style="min-width: 150px;">Student Name</th>
                                        <?php for ($d = 1; $d <= $days_in_month; $d++): ?>
                                            <th style="width: 25px;"><?php echo $d; ?></th>
                                        <?php endfor; ?>
                                        <th class="bg-success text-white">P</th>
                                        <th class="bg-danger text-white">A</th>
                                        <th class="bg-warning text-dark">L</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $stu): 
                                        $sid = $stu['id'];
                                        $total_p = 0;
                                        $total_a = 0;
                                        $total_l = 0;
                                    ?>
                                    <tr>
                                        <td class="text-start fw-semibold">
                                            <?php echo $stu['first_name'] . ' ' . $stu['last_name']; ?>
                                            <br><small class="text-muted"><?php echo $stu['student_id']; ?></small>
                                        </td>
                                        
                                        <?php for ($d = 1; $d <= $days_in_month; $d++): 
                                            $status = isset($attendance_data[$sid][$d]) ? $attendance_data[$sid][$d] : '-';
                                            $badge = "-";
                                            
                                            if ($status == 'present') {
                                                $badge = "<span class='text-success fw-bold'>P</span>";
                                                $total_p++;
                                            } elseif ($status == 'absent') {
                                                $badge = "<span class='text-danger fw-bold'>A</span>";
                                                $total_a++;
                                            } elseif ($status == 'late') {
                                                $badge = "<span class='text-warning fw-bold'>L</span>";
                                                $total_l++;
                                            } elseif ($status == 'excused') {
                                                $badge = "<span class='text-info fw-bold'>E</span>";
                                            }
                                        ?>
                                            <td><?php echo $badge; ?></td>
                                        <?php endfor; ?>

                                        <td class="fw-bold text-success bg-light"><?php echo $total_p; ?></td>
                                        <td class="fw-bold text-danger bg-light"><?php echo $total_a; ?></td>
                                        <td class="fw-bold text-warning bg-light"><?php echo $total_l; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php elseif ($class_id): ?>
                    <div class="alert alert-info">No students found in this class.</div>
                <?php endif; ?>

            </div>
        </main>
        <?php include "../footer.php"; ?>
    </div>
</div>
