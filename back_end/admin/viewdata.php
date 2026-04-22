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

// Get data
$query = "SELECT * FROM student_data";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Data</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

  <div class="container">
    <h2 class="text-center mt-4 mb-4">Student Data</h2>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead class="thead-dark">
          <tr>
            <th>SID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Father's Name</th>
            <th>Father's Mobile</th>
            <th>Category</th>
            <th>Department</th>
            <th>Email</th>
            <th>Password</th>
            <th>Gender</th>
            <th>Mobile</th>
            <th>Address</th>
            <th>Previous Study</th>
            <th>Percentage</th>
            <th>Rank</th>
            <th>Completion Year</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (isset($result) && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>".$row['sid']."</td>";
              echo "<td>".$row['first_name']."</td>";
              echo "<td>".$row['last_name']."</td>";
              echo "<td>".$row['fname']."</td>";
              echo "<td>".$row['fmobile']."</td>";
              echo "<td>".$row['catagory']."</td>";
              echo "<td>".$row['department']."</td>";
              echo "<td>".$row['email']."</td>";
              echo "<td>".$row['password']."</td>";
              echo "<td>".$row['gender']."</td>";
              echo "<td>".$row['mobile']."</td>";
              echo "<td>".$row['address']."</td>";
              echo "<td>".$row['prev_study']."</td>";
              echo "<td>".$row['percentage']."</td>";
              echo "<td>".$row['rank']."</td>";
              echo "<td>".$row['completion_year']."</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='16'>No records found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php
  mysqli_close($conn);
  ?>

</body>

</html>
