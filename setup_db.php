<?php
$host = "localhost";
$user = "root";
$password = "";

// Create connection
$conn = mysqli_connect($host, $user, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() . "<br>Please ensure your XAMPP MySQL server is running.");
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS project";
if (mysqli_query($conn, $sql)) {
    echo "Database 'project' created successfully or already exists.<br>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// Select the database
mysqli_select_db($conn, "project");

// SQL to create student_data table
$sql_student = "CREATE TABLE IF NOT EXISTS student_data (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255),
    last_name VARCHAR(255),
    fname VARCHAR(255),
    fmobile VARCHAR(255),
    catagory VARCHAR(255),
    department VARCHAR(255),
    email VARCHAR(255),
    password VARCHAR(255),
    gender VARCHAR(255),
    mobile VARCHAR(255),
    address TEXT,
    prev_study VARCHAR(255),
    percentage VARCHAR(255),
    rank VARCHAR(255),
    completion_year VARCHAR(255)
)";

if (mysqli_query($conn, $sql_student)) {
    echo "Table 'student_data' created successfully.<br>";
} else {
    echo "Error creating table 'student_data': " . mysqli_error($conn) . "<br>";
}

// SQL to create admin_data table
$sql_admin = "CREATE TABLE IF NOT EXISTS admin_data (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if (mysqli_query($conn, $sql_admin)) {
    echo "Table 'admin_data' created successfully.<br>";
    
    // Insert a default admin user if none exists
    $check_admin = mysqli_query($conn, "SELECT * FROM admin_data WHERE username='admin'");
    if(mysqli_num_rows($check_admin) == 0) {
        $insert_admin = "INSERT INTO admin_data (username, password) VALUES ('admin', 'admin123')";
        if(mysqli_query($conn, $insert_admin)) {
            echo "Default admin user inserted (Username: admin, Password: admin123).<br>";
        }
    }
} else {
    echo "Error creating table 'admin_data': " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);

echo "<h3>Database setup complete! You can now use the project.</h3>";
echo "<a href='index.html'>Go to Homepage</a>";
?>
