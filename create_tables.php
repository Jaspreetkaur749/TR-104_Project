<?php
include 'config.php';

echo "<h1>Database Table Creation Script</h1>";

// --- 1. Create ADMINS Table ---
$sql_admins = "CREATE TABLE IF NOT EXISTS admins (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_admins) === TRUE) {
    echo "<p style='color:green'>[SUCCESS] 'admins' table ready.</p>";
} else {
    echo "<p style='color:red'>[ERROR] creating 'admins' table: " . $conn->error . "</p>";
}

// --- 2. Create TEACHERS Table ---
$sql_teachers = "CREATE TABLE IF NOT EXISTS teachers (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_code VARCHAR(50) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    dob DATE,
    gender VARCHAR(20),
    status VARCHAR(20) DEFAULT 'active',
    address TEXT,
    qualification VARCHAR(255),
    experience INT(11),
    salary DECIMAL(10,2),
    photo VARCHAR(255),
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_teachers) === TRUE) {
    echo "<p style='color:green'>[SUCCESS] 'teachers' table ready.</p>";
} else {
    echo "<p style='color:red'>[ERROR] creating 'teachers' table: " . $conn->error . "</p>";
}

// --- 3. Create CLASSES Table ---
$sql_classes = "CREATE TABLE IF NOT EXISTS classes (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    section VARCHAR(50) NOT NULL,
    teacher_code VARCHAR(50), 
    room_number VARCHAR(50),
    class_start TIME,
    class_end TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_classes) === TRUE) {
    echo "<p style='color:green'>[SUCCESS] 'classes' table ready.</p>";
} else {
    echo "<p style='color:red'>[ERROR] creating 'classes' table: " . $conn->error . "</p>";
}

// --- 4. Create STUDENTS Table ---
$sql_students = "CREATE TABLE IF NOT EXISTS students (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    class VARCHAR(50),
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    dob DATE,
    gender VARCHAR(20),
    status VARCHAR(20) DEFAULT 'active',
    address TEXT,
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_students) === TRUE) {
    echo "<p style='color:green'>[SUCCESS] 'students' table ready.</p>";
} else {
    echo "<p style='color:red'>[ERROR] creating 'students' table: " . $conn->error . "</p>";
}

// --- 5. Create NOTICES Table ---
$sql_notices = "CREATE TABLE IF NOT EXISTS notices (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    notice_text TEXT NOT NULL,
    notice_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_notices) === TRUE) {
    echo "<p style='color:green'>[SUCCESS] 'notices' table ready.</p>";
} else {
    echo "<p style='color:red'>[ERROR] creating 'notices' table: " . $conn->error . "</p>";
}

// --- 6. Create ATTENDANCE Table ---
$sql_attendance = "CREATE TABLE IF NOT EXISTS attendance (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    student_id INT(11) NOT NULL,
    class_id INT(11) NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'excused') DEFAULT 'present',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_attendance) === TRUE) {
    echo "<p style='color:green'>[SUCCESS] 'attendance' table ready.</p>";
} else {
    echo "<p style='color:red'>[ERROR] creating 'attendance' table: " . $conn->error . "</p>";
}

// --- 7. Insert Default Admin ---
$admin_email = 'admin@example.com';
$check_admin = $conn->query("SELECT * FROM admins WHERE email = '$admin_email'");
if ($check_admin->num_rows == 0) {
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $sql_insert_admin = "INSERT INTO admins (name, email, password) VALUES ('Super Admin', '$admin_email', '$admin_pass')";
    if ($conn->query($sql_insert_admin) === TRUE) {
        echo "<p style='color:green'>[SUCCESS] Default admin created (Email: admin@example.com / Pass: admin123).</p>";
    } else {
        echo "<p style='color:red'>[ERROR] creating default admin: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color:orange'>[INFO] Default admin already exists.</p>";
}

echo "<hr><p><strong>Database Tables Setup Complete.</strong></p>";
?>
