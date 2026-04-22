<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "project";

$conn = mysqli_connect($hostname, $username, $password, $database);

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to export data to PDF
function exportToPDF($data) {
    require('fpdf.php');

    $pdf = new FPDF();
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('Arial', 'B', 14);

    // Add table headers
    $pdf->Cell(15, 10, 'SID', 1, 0, 'C');
    $pdf->Cell(30, 10, 'First Name', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Last Name', 1, 0, 'C');
    $pdf->Cell(40, 10, "Father's Name", 1, 0, 'C');
    $pdf->Cell(35, 10, "Father's Mobile", 1, 0, 'C');
    $pdf->Cell(25, 10, 'Category', 1, 0, 'C');
    $pdf->Cell(35, 10, 'Department', 1, 0, 'C');
    $pdf->Cell(40, 10, 'Email', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Password', 1, 0, 'C');
    $pdf->Cell(25, 10, 'Gender', 1, 0, 'C');
    $pdf->Cell(35, 10, 'Mobile', 1, 0, 'C');
    $pdf->Cell(50, 10, 'Address', 1, 0, 'C');
    $pdf->Cell(35, 10, 'Previous Study', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Percentage', 1, 0, 'C');
    $pdf->Cell(20, 10, 'Rank', 1, 0, 'C');
    $pdf->Cell(40, 10, 'Completion Year', 1, 1, 'C');

    // Set font for data
    //$pdf->SetFont('Arial', '', 12);

    // Add table rows
    foreach ($data as $row) {
        $pdf->Cell(15, 10, $row['sid'], 1, 0, 'C');
        $pdf->Cell(30, 10, $row['first_name'], 1, 0, 'C');
        $pdf->Cell(30, 10, $row['last_name'], 1, 0, 'C');
        $pdf->Cell(40, 10, $row['fname'], 1, 0, 'C');
        $pdf->Cell(35, 10, $row['fmobile'], 1, 0, 'C');
        $pdf->Cell(25, 10, $row['catagory'], 1, 0, 'C');
        $pdf->Cell(35, 10, $row['department'], 1, 0, 'C');
        $pdf->Cell(40, 10, $row['email'], 1, 0, 'C');
        $pdf->Cell(30, 10, $row['password'], 1, 0, 'C');
        $pdf->Cell(25, 10, $row['gender'], 1, 0, 'C');
        $pdf->Cell(35, 10, $row['mobile'], 1, 0, 'C');
        $pdf->Cell(50, 10, $row['address'], 1, 0, 'C');
        $pdf->Cell(35, 10, $row['prev_study'], 1, 0, 'C');
        $pdf->Cell(30, 10, $row['percentage'], 1, 0, 'C');
        $pdf->Cell(20, 10, $row['rank'], 1, 0, 'C');
        $pdf->Cell(40, 10, $row['completion_year'], 1, 1, 'C');
    }

    // Output the PDF
    $pdf->Output();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Data</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <h2 class="my-4">Export Data</h2>

        <div class="row">
            <div class="col-md-6">
                <form action="export.php" method="POST">
                    <button type="submit" name="exportAll" class="btn btn-primary">Export All Student Data</button>
                </form>
            </div>
            <div class="col-md-6">
                <form action="export.php" method="POST">
                    <button type="submit" name="exportTop5" class="btn btn-primary">Export Top 5 Students Data</button>
                </form>
            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['exportAll'])) {
        $query = "SELECT * FROM student_data";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
            exportToPDF($data);
        } else {
            echo "<div class='container'><p>No records found.</p></div>";
        }
    } elseif (isset($_POST['exportTop5'])) {
        $query = "SELECT * FROM student_data ORDER BY rank DESC LIMIT 5";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
            exportToPDF($data);
        } else {
            echo "<div class='container'><p>No records found.</p></div>";
        }
    }

    mysqli_close($conn);
    ?>

</body>

</html>
