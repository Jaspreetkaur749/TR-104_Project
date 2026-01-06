<?php
include "../header.php";
include "../config.php";

$id = $_GET['id'];

// Fetch teacher data
$qry = "SELECT * FROM teachers WHERE id='$id'";
$result = $conn->query($qry);
$tea = $result->fetch_assoc();

// UPDATE TEACHER
if (isset($_POST['update_teacher'])) {

    $teacher_code = $_POST['teacher_code'];
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $dob        = $_POST['dob'];
    $gender     = $_POST['gender'];
    $status     = $_POST['status'];
    $address    = $_POST['address'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'];
    $salary = $_POST['salary'];

    // Image setup
    $photo = $tea['photo'];

    // Upload new image if added
    if (!empty($_FILES['photo']['name'])) {
        $img_name = time() . "_" . $_FILES['photo']['name'];
        $target = "../uploads/teachers/" . $img_name;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photo = $img_name;
        }
    }

    // Update Query
    $sql = "UPDATE teachers SET 
                teacher_code='$teacher_code',
                first_name='$first_name',
                last_name='$last_name',
                email='$email',
                phone='$phone',
                dob='$dob',
                gender='$gender',
                status='$status',
                address='$address',
                qualification='$qualification',
                experience='$experience',
                salary='$salary',
                photo='$photo'
            WHERE id='$id'";

    if ($conn->query($sql)) {
        echo "<script>alert('Teacher Updated Successfully!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error Updating Teacher!</div>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Update Teacher</h4>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-4">

                    <!-- Teacher ID -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Teacher ID</label>
                        <input type="text" class="form-control form-control-lg"
                            name="teacher_code" value="<?php echo $tea['teacher_code']; ?>" required>
                    </div>

                    <!-- First Name -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">First Name</label>
                        <input type="text" class="form-control form-control-lg"
                            name="first_name" value="<?php echo $tea['first_name']; ?>" required>
                    </div>

                    <!-- Last Name -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Last Name</label>
                        <input type="text" class="form-control form-control-lg"
                            name="last_name" value="<?php echo $tea['last_name']; ?>" required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control form-control-lg"
                            name="email" value="<?php echo $tea['email']; ?>" required>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" class="form-control form-control-lg"
                            name="phone" value="<?php echo $tea['phone']; ?>" required>
                    </div>

                    <!-- DOB -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date of Birth</label>
                        <input type="date" class="form-control form-control-lg"
                            name="dob" value="<?php echo $tea['dob']; ?>" required>
                    </div>

                    <!-- Gender -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Gender</label>
                        <select name="gender" class="form-select form-select-lg" required>
                            <option value="male"   <?php if($tea['gender']=="male") echo "selected"; ?>>Male</option>
                            <option value="female" <?php if($tea['gender']=="female") echo "selected"; ?>>Female</option>
                            <option value="other"  <?php if($tea['gender']=="other") echo "selected"; ?>>Other</option>
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-lg" required>
                            <option value="active"   <?php if($tea['status']=="active") echo "selected"; ?>>Active</option>
                            <option value="inactive" <?php if($tea['status']=="inactive") echo "selected"; ?>>Inactive</option>
                        </select>
                    </div>

                    <!-- Qualification -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Qualification</label>
                        <input type="text" class="form-control form-control-lg"
                            name="qualification" value="<?php echo $tea['qualification']; ?>">
                    </div>

                    <!-- Experience -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Experience (Years)</label>
                        <input type="number" class="form-control form-control-lg"
                            name="experience" value="<?php echo $tea['experience']; ?>">
                    </div>

                    <!-- Salary -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Salary (₹)</label>
                        <input type="number" class="form-control form-control-lg"
                            name="salary" value="<?php echo $tea['salary']; ?>">
                    </div>

                    <!-- Address -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea class="form-control form-control-lg" name="address" rows="3"><?php echo $tea['address']; ?></textarea>
                    </div>

                    <!-- Photo -->
                   
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" class="form-control form-control-lg mb-2" name="photo" accept="image/*">
                        <?php if (!empty($tea['photo'])) { ?>
                            <img src="../uploads/teachers/<?php echo htmlspecialchars($tea['photo']); ?>" 
                                alt="Current Photo" class="img-thumbnail" style="width:70px; height:70px; border-radius:50%; display: block;">
                        <?php } else { ?>
                            <p class="text-muted small">No photo uploaded yet.</p>
                        <?php } ?>
                    </div>

                <div class="mt-4 text-end">
                    <button type="submit" name="update_teacher" class="btn btn-primary btn-lg px-4">
                        Update Teacher
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../footer.php"; ?>
