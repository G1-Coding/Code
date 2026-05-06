<?php
    include "conection.php";
    $sql = "create table tb_test(
        id int unsigned auto_increment primary key,
        firstName varchar(100) not null,
        lastName varchar(100) not null,   
        email varchar(100)
    )";

    if(mysqli_query($conn, $sql)) {
        echo "Table tb_test created successfully";
    } else {
        echo "Error creating table:". mysqli_error($conn);
    }

?>