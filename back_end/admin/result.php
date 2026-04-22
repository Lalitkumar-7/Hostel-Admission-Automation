<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <title>Result</title>
</head>

<body>
  <div class="container">
    <h1>Seat Allocation and Admission Result</h1>
    <form method="post" action="">
      <div class="form-group">
        <label for="totalSeats">Total Number of Seats Available:</label>
        <input type="number" class="form-control" id="totalSeats" name="totalSeats" required>
      </div>
      <button type="submit" class="btn btn-primary">Generate Result</button>
    </form>

    <?php      
    $host = "localhost";  
    $user = "root";  
    $password = '';  
    $db_name = "project";  
      
    $conn = mysqli_connect($host, $user, $password, $db_name);  
    if(mysqli_connect_errno()) {  
        die("Failed to connect with MySQL: ". mysqli_connect_error());  
    }  

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $totalSeats = $_POST["totalSeats"];

      // Calculate seat allocation percentages
      $scSeats = round($totalSeats * 0.35);
      $obcSeats = round($totalSeats * 0.20);
      $stSeats = round($totalSeats * 0.20);
      $openSeats = $totalSeats - ($scSeats + $obcSeats + $stSeats);

      // Display seat allocation summary
      echo "<h3>Task 1: Seat Allocation :</h3>";
      echo "<table class='table'>";
      echo "<thead>";
      echo "<tr>";
      echo "<th>Category</th>";
      echo "<th>Total Seats</th>";
      echo "</tr>";
      echo "</thead>";
      echo "<tbody>";
      echo "<tr>";
      echo "<td>SC</td>";
      echo "<td>$scSeats</td>";
      echo "</tr>";
      echo "<tr>";
      echo "<td>OBC</td>";
      echo "<td>$obcSeats</td>";
      echo "</tr>";
      echo "<tr>";
      echo "<td>ST</td>";
      echo "<td>$stSeats</td>";
      echo "</tr>";
      echo "<tr>";
      echo "<td>Open</td>";
      echo "<td>$openSeats</td>";
      echo "</tr>";
      echo "</tbody>";
      echo "</table>";

      // Task 2: Allocate Seats to Students
      echo "<h3>Task 2: Seats Allocated to Students:</h3>";
      echo "<table class='table'>";
      echo "<thead>";
      echo "<tr>";
      echo "<th>SID</th>";
      echo "<th>First Name</th>";
      echo "<th>Last Name</th>";
      echo "<th>Catagery</th>";
      echo "<th>Department</th>";
      echo "</tr>";
      echo "</thead>";
      echo "<tbody>";

      allocateSeats($conn, 'SC', $scSeats);
      allocateSeats($conn, 'OBC', $obcSeats);
      allocateSeats($conn, 'ST', $stSeats);
      allocateSeats($conn, 'Open', $openSeats);

      echo "</tbody>";
      echo "</table>";
    }

    function allocateSeats($conn, $category, $seats)
    {
      $query = "SELECT * FROM student_data WHERE catagory='$category' ORDER BY rank DESC LIMIT $seats";
      $result = mysqli_query($conn, $query);

      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['sid'] . "</td>";
        echo "<td>" . $row['first_name'] . "</td>";
        echo "<td>" . $row['last_name'] . "</td>";
        echo "<td>" . $row['catagory'] . "</td>";
        echo "<td>" . $row['department'] . "</td>";
        echo "</tr>";
      }
    }
    ?>

  </div>
</body>

</html>
