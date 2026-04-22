<?php

     // validations 
    
    $namecheck = '/^[a-zA-Z\s]+$/';                      //alphabets and spaces only
    $emailcheck = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/';
    $mobilecheck = '/^\d{10}$/';                         // allow numbers only, 10 digits
    //$completion_year_check = '/^(200[0-9]|202[0-3])$/';
    $percentagecheck = '/^(?:100(?:\.0{1,2})?|\d{1,2}(?:\.\d{1,2})?)$/'; // only 0 to 100
    $checkpass = '/^.{0,8}$/';                           // only 8 number allowed
    $checkrank = '/^(?!0+$)\d+(\.\d+)?$/';              // 0 and negative numbers are not allowed
    
    if (!preg_match($namecheck,$first_name)) {

      echo 'invalid first name, only alphabets and spaces are allowed'; 
    }
    if (!preg_match($namecheck,$last_name)) {

      echo 'invalid last name, only alphabets and spaces are allowed'; 
    }
    if (!preg_match($mobilecheck, $mobile)) {

      echo 'Invalid mobile number. It should be 10 digits.</p>'; 
    }
    if (!preg_match($emailcheck, $email)) {

      echo 'invalid email address , write it in correct format'; 
    }
    // if (!preg_match($completion_year_check ,$completion_year)) {

    //   echo 'the completion year is allowed only between 2000 to 2023'; 
    // }
    if (!preg_match($emailcheck, $email)) {

      echo 'invalid percentage  ,it should be between 0 to 100'; 
    }
    if (!preg_match($checkrank, $rank)) {

      echo 'invalid rank ,zero and negative are not allowed';
    }
    if (!preg_match($checkpass, $password)) {

      echo 'invalid password , only 8 characters are allowed';
    }
    if (!preg_match($checkpass, $conpassword)) {

      echo 'invalid confirm password , only 8 characters are  allowed';
    }
    if(!($password==$conpassword)) {

      echo 'invalid confirm password, confirm password must be same as password';
    }

?>