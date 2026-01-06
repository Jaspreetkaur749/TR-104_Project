<?php include "../header.php"; ?>
<?php include "../config.php"; ?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">About Us</h1>
            <a href="aboutus-add.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add New
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">About Us</li>
        </ol>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-table me-1"></i> About Us Pages
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th style="width:120px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                        $qry = "SELECT * FROM aboutus ORDER BY id DESC";
                        $result = $conn->query($qry);

                        while($row = $result->fetch_assoc()):

                        $img = !empty($row['page_image']) 
                            ? "../uploads/aboutus/".$row['page_image']
                            : "../assets/no-image.png";
                    ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['page_title'] ?></td>

                            <td style="max-width:280px; white-space:normal;">
                                <?= substr(strip_tags($row['page_description']), 0, 100) ?>...
                            </td>

                            <td>
                                <img src="<?= $img ?>" height="70" class="rounded">
                            </td>

                            <td>
                                <a href="aboutus-edit.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-warning">
                                   <i class="fas fa-edit"></i>
                                </a>

                                <a href="aboutus-delete.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this page?');">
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
