<?php
    $serverName = "localhost";
    $userName = "root";
    $password = "";
    $dbName = "db_it012a2";

    $conn = mysqli_connect($serverName, $userName, $password, $dbName);
    if(!$conn) {
        die("Connection failed: ". mysqli_connect_error());
    } 
    // else {
    //     echo "Connected Successfully";
    // }

?>