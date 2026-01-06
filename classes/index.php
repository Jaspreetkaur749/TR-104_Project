<?php include "../header.php"; ?>
<?php include "../config.php"; ?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">Classes List</h1>
            <a href="add-classes.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Class
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Classes</li>
        </ol>

        <?php display_session_message(); ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-table me-1"></i> Class Data
            </div>
            <div class="card-body">

                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Class Name</th>
                            <th>Teacher Name</th>
                            <th>Room Number</th>
                            <th>Class Strength</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th style="width:120px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher') {
    
    $teacher_code = $_SESSION['user_id'];

    // Only show classes of this teacher
    $query = "
        SELECT classes.*, teachers.first_name, teachers.last_name 
        FROM classes
        LEFT JOIN teachers ON classes.teacher_code = teachers.teacher_code
        WHERE classes.teacher_code = '$teacher_code'
        ORDER BY classes.id DESC
    ";

} else {

    // Admin: show all classes
    $query = "
        SELECT classes.*, teachers.first_name, teachers.last_name 
        FROM classes
        LEFT JOIN teachers ON classes.teacher_code = teachers.teacher_code
        ORDER BY classes.id DESC
    ";
}

$result = $conn->query($query);

while ($row = $result->fetch_assoc()):
?>
    <tr>
        <td><?= $row['class_name']; ?></td>

        <!-- Teacher Name from teachers table -->
        <td><?= $row['first_name'] . " " . $row['last_name']; ?></td>

        <td><?= $row['room_number']; ?></td>
        <td><?= $row['class_strength_limit']; ?></td>
        <td><?= date('H:i', strtotime($row['class_start'])); ?></td>
        <td><?= date('H:i', strtotime($row['class_end'])); ?></td>

             <td style="width:150px;">
    <a href="view-classes.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info text-white" title="View Details">
        <i class="fas fa-eye"></i>
    </a>
            <a href="edit-class.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">
                <i class="fas fa-edit"></i>
            </a>

            <a href="delete-class.php?id=<?= $row['id']; ?>" 
               class="btn btn-sm btn-danger"
               onclick="return confirm('Delete this class?');">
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
</div>
</div>
