<?php 
include "../header.php";
include "../config.php";

$id = $_GET['id']; 

// Fetch current class
$result = $conn->query("SELECT * FROM classes WHERE id='$id'");
$cls = $result->fetch_assoc();

// Fetch all teachers
$teachers = $conn->query("SELECT teacher_code, first_name, last_name FROM teachers ORDER BY first_name ASC");

// ---------- UPDATE CODE ----------
if (isset($_POST['update_class'])) {

    $class_name     = $_POST['class_name'];
    $teacher_code   = $_POST['teacher_code']; // teacher_code selected from dropdown
    $room_number    = $_POST['room_number'];
    $class_strength = $_POST['class_strength_limit'];
    $class_start    = $_POST['class_start'];   
    $class_end      = $_POST['class_end'];     

    // Validation
    if (empty($class_name) || empty($teacher_code)) {
        echo "<div class='alert alert-danger'>Class Name and Teacher cannot be empty.</div>";
    } else {

        $sql = "UPDATE classes SET
                    class_name='$class_name',
                    teacher_code='$teacher_code',
                    room_number='$room_number',
                    class_strength_limit='$class_strength',
                    class_start='$class_start',
                    class_end='$class_end'
                WHERE id='$id'";

        if ($conn->query($sql)) {
            echo "<script>alert('Class Updated Successfully!'); window.location='index.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Update Failed! ".$conn->error."</div>";
        }
    }
}
?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
<div class="container-fluid px-4">

<h1 class="mt-4 text-primary fw-bold">✏ Edit Class</h1>

<div class="card shadow-sm mt-4">
<div class="card-header bg-primary text-white">
    <h5 class="mb-0">Update Class Details</h5>
</div>

<div class="card-body p-4">

<form method="post" action="edit-class.php?id=<?php echo $id; ?>">

<div class="row g-4">

    <!-- CLASS NAME -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Class Name</label>
        <input type="text" class="form-control form-control-lg"
        name="class_name" value="<?php echo $cls['class_name']; ?>" required>
    </div>

    <!-- TEACHER SELECTION -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Teacher</label>
        <select name="teacher_code" class="form-control form-control-lg" required>
            <option value="">Select Teacher</option>
            <?php while($t = $teachers->fetch_assoc()): ?>
                <option value="<?= $t['teacher_code']; ?>" 
                    <?= ($cls['teacher_code'] == $t['teacher_code']) ? 'selected' : ''; ?>>
                    <?= $t['first_name'] . " " . $t['last_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- ROOM NUMBER -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Room Number</label>
        <input type="text" class="form-control form-control-lg"
        name="room_number" value="<?php echo $cls['room_number']; ?>">
    </div>

    <!-- CLASS STRENGTH -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Class Strength Limit</label>
        <input type="number" class="form-control form-control-lg"
        name="class_strength_limit" value="<?php echo $cls['class_strength_limit']; ?>" required>
    </div>

    <!-- START TIME -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Class Start Time</label>
        <input type="time" class="form-control form-control-lg" 
               name="class_start" value="<?php echo $cls['class_start']; ?>">
    </div>

    <!-- END TIME -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Class End Time</label>
        <input type="time" class="form-control form-control-lg" 
               name="class_end" value="<?php echo $cls['class_end']; ?>">
    </div>

    <!-- UPDATE BUTTON -->
    <div class="col-12 d-flex justify-content-end">
        <button type="submit" name="update_class" class="btn btn-primary btn-lg">
            <i class="fas fa-save me-2"></i>Update Class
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
