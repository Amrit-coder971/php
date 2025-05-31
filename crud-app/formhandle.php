<?php
include "dbConnection.php";

$name = $address = $email = $age = $gender = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $email = $_POST["email"];
    $gender = $_POST["gender"];
    $address = $_POST["address"];

    create($conn, $name, $address, $email, $age, $gender);
}

function create($conn, $name, $address, $email, $age, $gender)
{
    $query = "INSERT INTO student(Name, Age, Email, Gender, Address) 
          VALUES ('$name', '$age', '$email', '$gender', '$address')";
    if ($conn->query($query) === TRUE) {
        echo "Record inserted successfully";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>


<!-- <a href="index.php">go back to the form</a> -->
