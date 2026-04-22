<?php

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