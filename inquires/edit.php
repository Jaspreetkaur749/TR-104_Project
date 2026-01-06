<?php
include "../header.php";
include "../config.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM contact_messages WHERE id='$id'");
$data = $result->fetch_assoc();

if (isset($_POST['update_contact'])) {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "UPDATE contact_messages SET 
                name = '$name',
                email = '$email',
                subject = '$subject',
                message = '$message'
            WHERE id='$id'";

    if ($conn->query($sql)) {
        echo "<script>alert('Contact Updated Successfully!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error Updating Contact!</div>";
    }
}
?>

<!-- DASHBOARD LAYOUT -->
<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold text-primary"> ✏️ Edit Contact Message</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Back to Contact Messages
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="index.php">Contact Messages</a></li>
            <li class="breadcrumb-item active">Edit Contact</li>
        </ol>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Edit Contact Details</h5>
            </div>
        </div>

        <div class="card-body p-4">

            <form method="post" action="">
                <div class="row g-4">

                    <!-- Name -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control form-control-lg"
                               value="<?php echo $data['name']; ?>" required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg"
                               value="<?php echo $data['email']; ?>" required>
                    </div>

                    <!-- Subject -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Subject</label>
                        <input type="text" name="subject" class="form-control form-control-lg"
                               value="<?php echo $data['subject']; ?>" required>
                    </div>

                    <!-- Message -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea name="message" class="form-control form-control-lg" rows="5" required><?php
                            echo $data['message'];
                        ?></textarea>
                    </div>

                </div>

                <div class="mt-4 text-end">
                    <button type="submit" name="update_contact" class="btn btn-primary btn-lg px-4">
                        Update Contact
                    </button>
                </div>

            </form>

        </div>

    </div>
</main>

<?php include "../footer.php"; ?>
</div>
</div>
