<?php

$servername = "l";
$username = "d";    
$password = "p";
$dbname = "k";

$conn =new mysqli($servername, $username, $password, $dbname);
if($conn ->connect_error){
    die("OOps! Something went wrong". $conn ->connect_error);
}else
{
    echo"Connection Successfull";
}

$fname = $_POST["firstname"];
$lname = $_POST["lastname"];

$sqli = "INSERT INTO students (FirstName,LastName) VALUES ('$fname','$lname')";

if(mysqli_query( $conn, $sqli))
    {
        echo "Added Successfull";
    }else{
        echo "Somthing went wrong";
    }

mysqli_close($conn);

?>