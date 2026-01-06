<?php include "../header.php"; ?>
<?php include "../config.php"; ?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">Trainers</h1>
            <a href="add-trainers.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Trainer
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Trainers</li>
        </ol>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-users me-2"></i> Trainers List
            </div>

            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Join Link</th>
                            <th>Image</th>
                            <th style="width:120px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                        $qry = "SELECT * FROM trainers ORDER BY id DESC";
                        $result = $conn->query($qry);

                        while($row = $result->fetch_assoc()):
                        
                        $img = !empty($row['image']) 
                                ? "../uploads/trainers/".$row['image'] 
                                : "../assets/no-image.png";
                    ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['category'] ?></td>

                            <td style="max-width:250px; white-space:normal;">
                                <?= substr(strip_tags($row['description']), 0, 100) ?>...
                            </td>

                            <td>
                                <a href="<?= $row['join_link'] ?>" target="_blank">
                                    <?= $row['join_link'] ?>
                                </a>
                            </td>

                            <td>
                                <img src="<?= $img ?>" height="70" class="rounded">
                            </td>

                            <td>
                                <a href="edit-trainers.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="delete-trainers.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this trainer?');">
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
