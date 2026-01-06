<?php 
include "../header.php"; 
include "../config.php";

// RBAC Check
if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}
?>

<div id="layoutSidenav">
    <?php include "../sidebar.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4 text-primary fw-bold">📅 Attendance Management</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Attendance</li>
                </ol>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Select Class & Date</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="take_attendance.php" method="GET">
                            <div class="row g-3">
                                
                                <div class="col-md-5">
                                    <label class="form-label fw-bold">Select Class</label>
                                    <select name="class_id" class="form-select form-select-lg" required>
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
                                            echo "<option value='{$row['id']}'>{$row['class_name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label fw-bold">Select Date</label>
                                    <input type="date" name="date" class="form-control form-control-lg" 
                                           value="<?php echo date('Y-m-d'); ?>" required>
                                </div>

                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success btn-lg w-100">
                                        <i class="fas fa-check-circle me-2"></i>Proceed
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </main>
        <?php include "../footer.php"; ?>
    </div>
</div>
