<?php include "../header.php"; ?>
<?php include "../config.php"; ?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">Courses</h1>
            <a href="add-course.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add New
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Courses</li>
        </ol>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-table me-1"></i> Course List
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Course Image</th>
                            <th>Trainer Name</th>
                            <th>Trainer Image</th>
                            <th style="width:120px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                        $qry = "SELECT * FROM courses ORDER BY id DESC";
                        $result = $conn->query($qry);

                        while($row = $result->fetch_assoc()):

                        $course_img = !empty($row['course_image']) 
                            ? "../uploads/course/".$row['course_image']
                            : "../assets/no-image.png";

                        $trainer_img = !empty($row['trainer_image'])
                            ? "../uploads/trainer/".$row['trainer_image']
                            : "../assets/no-image.png";
                    ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['title'] ?></td>
                            <td><?= $row['category'] ?></td>
                            <td>$<?= $row['price'] ?></td>
                            <td style="max-width:250px; white-space:normal;">
                                <?= substr(strip_tags($row['description']), 0, 100) ?>...
                            </td>
                            <td>
                                <img src="<?= $course_img ?>" height="70" class="rounded">
                            </td>
                            <td><?= $row['trainer_name'] ?></td>
                            <td>
                                <img src="<?= $trainer_img ?>" height="70" class="rounded">
                            </td>
                            <td>
                                <a href="edit-course.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-warning">
                                   <i class="fas fa-edit"></i>
                                </a>

                                <a href="delete-course.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this course?');">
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
