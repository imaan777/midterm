<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Name = $_POST["Name"];
    $Age = $_POST["Age"];
    $Roll_number = $_POST["Roll_number"];
    $Email = $_POST["Email"];
    $Phone = $_POST["Phone"];
    $Department = $_POST["Department"];
    $Reg_date = $_POST["Reg_date"];
    
    $Name = trim($Name);
    $Age = trim($Age);
    $Roll_number = trim($Roll_number);
    $Email = trim($Email);
    $Phone = trim($Phone);
    $Department = trim($Department);
    $Reg_date = trim($Reg_date);
    
    if (empty($Name) || empty($Age) || empty($Roll_number) || empty($Email) || empty($Phone) || empty($Department) || empty($Reg_date)) {
        echo "All fields are required.";
        die();
    }
    
    $check_email = "SELECT * FROM students WHERE Email='$Email'";
    $result_email = mysqli_query($conn, $check_email);
    if (mysqli_num_rows($result_email) > 0) {
        echo "Email already exists. Please use a different email.";
        die();
    }
    
    $check_phone = "SELECT * FROM students WHERE Phone='$Phone'";
    $result_phone = mysqli_query($conn, $check_phone);
    if (mysqli_num_rows($result_phone) > 0) {
        echo "Phone number already exists. Please use a different phone number.";
        die();
    }
    
    $check_roll = "SELECT * FROM students WHERE Roll_number='$Roll_number'";
    $result_roll = mysqli_query($conn, $check_roll);
    if (mysqli_num_rows($result_roll) > 0) {
        echo "Roll number already exists. Please use a different roll number.";
        die();
    }

    $sql = "INSERT INTO students (Name, Age, Roll_number, Email, Phone)
VALUES ('$Name', '$Age', '$Roll_number', '$Email', '$Phone')";

    if (mysqli_query($conn, $sql)) {
        $Student_id = mysqli_insert_id($conn);
        
        $sql2 = "INSERT INTO courses (Department, Reg_date, Student_id)
VALUES ('$Department', '$Reg_date', '$Student_id')";

        if (mysqli_query($conn, $sql2)) {
            echo "New record created successfully";
            header("Location: ../index.php");
            exit();
        } else {
            echo "Error: " . $sql2 . "<br>" . mysqli_error($conn);
        }
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    header("Location: ../index.php");
}
