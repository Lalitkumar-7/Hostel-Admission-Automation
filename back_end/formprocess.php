<?php 
   
    if(isset($_POST['submit'])) {
    
     $first_name           = $_POST['fname'];
     $last_name            = $_POST['lname'];
     $fname                = $_POST['ffname'];
     $fmobile              = $_POST['fmobile'];
     $catagory             = $_POST['catagory'];
     $department           = $_POST['department'];
     $email                = $_POST['email'];
     $password             = $_POST['pass'];
     $conpassword          = $_POST['conpass'];
     $gender               = $_POST['gender'];
     $mobile               = $_POST['mobile'];
     $address              = $_POST['address'];
     $prev_study           = $_POST['prev_study'];
     $percentage           = $_POST['percentages'];
     $rank                 = $_POST['rank'];
     $completion_year      = $_POST['year'];

     // validations
     include 'validations.php';  // will generate warning if file not found ,(require() will not)

     $host = "localhost";
     $user = "root";
     $password = "";
     $database  = "project";

     $connection = mysqli_connect($host,$user,$password,$database);

         if($connection){
            echo "you are connected succesfully !";
          } else {
                 echo "connection Failed !!";
          }
     
     $query = "INSERT INTO student_data (`first_name`, `last_name`, `fname`, `fmobile`, `catagory`, `department`, `email`, `password`, `gender`, `mobile`, `address`, `prev_study`, `percentage`, `rank`, `completion_year`) VALUES ('$first_name', '$last_name', '$fname', '$fmobile', '$catagory', '$department', '$email', '$password', '$gender', '$mobile', '$address', '$prev_study', '$percentage', '$rank', '$completion_year')";

     mysqli_query($connection,$query);
     
  }

 ?>