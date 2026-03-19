<?php 
include "functions.php";
include "db.php";

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $keys = ['name','surname','age','email','username','password'];

    foreach($keys as $value){
        checkIssetAndEmpty($value);
    }

    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $age = $_POST['age'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $status = $_POST['status'];
    
    $sql = "INSERT INTO users (name,surname,age,email,username,password,status) 
    VALUES ('$name','$surname','$age','$email','$username','$password','$status')";


    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }


}