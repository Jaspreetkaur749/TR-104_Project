<?php
include 'config.php';

echo "<h1>Database Setup Script</h1>";

// 1. Add 'password' column to 'teachers' table if it doesn't exist
$check_col = $conn->query("SHOW COLUMNS FROM teachers LIKE 'password'");
if ($check_col->num_rows == 0) {
    $sql = "ALTER TABLE teachers ADD COLUMN password VARCHAR(255) NOT NULL AFTER email";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green'>[SUCCESS] Added 'password' column to 'teachers' table.</p>";
    } else {
        echo "<p style='color:red'>[ERROR] adding 'password' column: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color:orange'>[INFO] 'password' column already exists in 'teachers'.</p>";
}

// 2. Create 'admins' table
$sql_admins = "CREATE TABLE IF NOT EXISTS admins (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_admins) === TRUE) {
    echo "<p style='color:green'>[SUCCESS] 'admins' table checked/created.</p>";
} else {
    echo "<p style='color:red'>[ERROR] creating 'admins' table: " . $conn->error . "</p>";
}

// 3. Add default admin user if not exists
$admin_email = 'admin1@example.com';
$check_admin = $conn->query("SELECT * FROM admins WHERE email = '$admin_email'");
if ($check_admin->num_rows == 0) {
    $admin_pass = password_hash('admin1234', PASSWORD_DEFAULT);
    $sql_insert_admin = "INSERT INTO admins (name, email, password) VALUES ('Super Admin', '$admin_email', '$admin_pass')";
    if ($conn->query($sql_insert_admin) === TRUE) {
        echo "<p style='color:green'>[SUCCESS] Default admin created (Email: admin@example.com / Pass: admin123).</p>";
    } else {
        echo "<p style='color:red'>[ERROR] creating default admin: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color:orange'>[INFO] Default admin already exists.</p>";
}

// 4. Add 'teacher_code' to 'classes' table to link class to a specific teacher ID (not just name)
$check_col_class = $conn->query("SHOW COLUMNS FROM classes LIKE 'teacher_code'");
if ($check_col_class->num_rows == 0) {
    // Assuming teacher_code in teachers table is a VARCHAR (based on add-teacher.php input)
    // If it's the auto-inc ID, we should use INT. 
    // Looking at add-teacher.php: $teacher_code = trim($_POST['teacher_code']); -> It's a manual string ID (e.g. T1).
    // So we add VARCHAR.
    $sql = "ALTER TABLE classes ADD COLUMN teacher_code VARCHAR(50) AFTER teacher_name";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green'>[SUCCESS] Added 'teacher_code' column to 'classes' table.</p>";
    } else {
        echo "<p style='color:red'>[ERROR] adding 'teacher_code' column: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color:orange'>[INFO] 'teacher_code' column already exists in 'classes'.</p>";
}

echo "<hr><p><strong>Setup Complete. Please delete this file or restrict access after use.</strong></p>";
?>
