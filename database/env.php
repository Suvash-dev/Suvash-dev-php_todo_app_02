<?php


$databaseHost = "localhost";
$dataUserName = "root";
$dataPassword = "";
$databaseName = "fdl_crud";


// Create connection
$conn = mysqli_connect($databaseHost, $dataUserName, $dataPassword, $databaseName);

// Check connection
if (!$conn) {
    echo "Something went wrong";
}

echo "Connected successfully";
?>