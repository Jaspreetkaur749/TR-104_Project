<?php
session_start();
include "../config.php";
include "../header.php";

$errors = [];

if (isset($_POST['submit_teacher'])) {

    $class_name  = trim($_POST['class_name']);
    $room_number = trim($_POST['room_number']);
    $strength    = trim($_POST['class_strength_limit']);
    $class_start = trim($_POST['class_start']);
    $class_end   = trim($_POST['class_end']);

    
    if ($_SESSION['role'] == 'admin') {
        $teacher_code = trim($_POST['teacher_code']);
    } else {
        $teacher_code = $_SESSION['user_id'];
    }

    /*  Validations */
    if ($class_name == "")
        $errors[] = "Class name is required.";

    if ($teacher_code == "")
        $errors[] = "Teacher is required.";

    if ($strength == "" || !is_numeric($strength))
        $errors[] = "Class strength must be a number.";

    if ($class_start == "" || $class_end == "")
        $errors[] = "Class start and end time required.";

    /*Insert */
    if (empty($errors)) {

        $stmt = $conn->prepare("
            INSERT INTO classes 
            (class_name, teacher_code, room_number, class_strength_limit, class_start, class_end)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssss",
            $class_name,
            $teacher_code,
            $room_number,
            $strength,
            $class_start,
            $class_end
        );

        if ($stmt->execute()) {
            echo "<script>window.location.href='index.php';</script>";
            exit;
        } else {
            $errors[] = "Database Error: " . $conn->error;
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
        <h1 class="fw-bold text-primary">➕ Add Class + Teacher</h1>
        <a href="index.php" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i> Back to Class
        </a>
    </div>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php">Class</a></li>
        <li class="breadcrumb-item active">Add Class</li>
    </ol>

    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo "• $e <br>"; ?>
        </div>
    <?php } ?>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">
                <i class="fas fa-school me-2"></i> Class & Teacher Details
            </h5>
        </div>

        <div class="card-body p-4">
        <form method="post">

            <div class="row g-4">

                <!-- Class Name -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Class Name</label>
                    <input type="text" name="class_name" class="form-control form-control-lg" required>
                </div>

                <!-- Teacher Dropdown -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Teacher </label>
                    <select name="teacher_code" class="form-control form-control-lg" required>

                        <option value="">Select Teacher</option>

                        <?php
                        $qry = "SELECT teacher_code, first_name, last_name FROM teachers";
                        $res = $conn->query($qry);

                        while ($row = $res->fetch_assoc()) {

                            $t_id = $row['teacher_code'];
                            $name = $row['first_name'].' '.$row['last_name'];

                            $selected = '';
                            $disabled = '';

                            if ($_SESSION['role'] != 'admin') {
                                if ($t_id == $_SESSION['user_id']) {
                                    $selected = 'selected';
                                } else {
                                    $disabled = 'disabled';
                                }
                            }

                            echo "<option value='$t_id' $selected $disabled>
                                    $name ($t_id)
                                  </option>";
                        }
                        ?>

                    </select>
                </div>

                <!-- Room Number -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Room Number</label>
                    <input type="text" name="room_number" class="form-control form-control-lg">
                </div>

                <!-- Strength -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Class Strength Limit</label>
                    <input type="number" name="class_strength_limit" class="form-control form-control-lg" required>
                </div>

                <!-- Start Time -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Class Start Time</label>
                    <input type="time" name="class_start" class="form-control form-control-lg" required>
                </div>

                <!-- End Time -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Class End Time</label>
                    <input type="time" name="class_end" class="form-control form-control-lg" required>
                </div>

                <!-- Submit -->
                <div class="col-12 d-flex justify-content-end pt-4">
                    <button type="submit" name="submit_teacher" class="btn btn-primary btn-lg px-4">
                        Save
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
