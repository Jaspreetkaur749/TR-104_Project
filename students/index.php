<?php include "../header.php"; ?>
<?php include "../config.php"; ?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">Students List</h1>
            <a href="add-student.php" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Add Student
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Students</li>
        </ol>

        <?php display_session_message(); ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-table me-1"></i> Students Data
            </div>
            <div class="card-body">
<table id="datatablesSimple" class="display nowrap table table-bordered table-striped" style="width:100%">
    <thead class="table-light">
        <tr>
            <th>Photo</th>
            <th>Student ID</th>
            <th>Name</th>
            <th>Class</th>
            <th>Email</th>
            <th>Phone</th>
             <th>Gender</th>
            <th>Status</th>
            <th>Address</th>
            <th style="width: 180px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher') {
            $teacher_code = $_SESSION['user_id'];
            // Join with classes table to check teacher_code
            $query = "SELECT s.* FROM students s 
                      JOIN classes c ON s.class = c.id 
                      WHERE c.teacher_code = '$teacher_code' 
                      ORDER BY s.id DESC";
        } else {
            $query = "SELECT * FROM students ORDER BY id DESC";
        }
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()):
            $photo = $row['photo'] 
                ? "../uploads/students/" . $row['photo'] 
                : "../assets/no-image.png";
        ?>
       <tr>
    <td><img src="<?= $photo ?>" style="width:55px; height:55px; object-fit:cover; border-radius:50%;"></td>
    <td><?= $row['student_id']; ?></td>
    <td><?= $row['first_name'] . " " . $row['last_name']; ?></td>
    <td><?= $row['class']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['phone']; ?></td>

<td><?= $row['gender']; ?></td>

<td>
    <?= $row['status'] === "active"
        ? "<span class='badge bg-success'>Active</span>"
        : "<span class='badge bg-secondary'>Inactive</span>";
    ?>
</td>

<td><?= $row['address']; ?></td>
 
 
 

    <td style="width:170px;">
    <a href="view-student.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info text-white" title="View Details">
        <i class="fas fa-eye"></i>
    </a>
    <a href="edit-student.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
        <i class="fas fa-edit"></i>
    </a>
    <a href="delete-student.php?id=<?= $row['id']; ?>" 
       class="btn btn-sm btn-danger"
       onclick="return confirm('Are you sure you want to delete this student?');" title="Delete">
       <i class="fas fa-trash"></i>
    </a>
    
</td>

</tr>

        <?php endwhile; ?>
    </tbody>
</table>


            </div>
        </div>

    </div>
</main>

<?php include "../footer.php"; ?>
