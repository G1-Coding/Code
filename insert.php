<?php
    include "conection.php";
    $sql = "insert into tb_product(name, price, qty, cat_id, img, status, created) 
                            values ('Dasani', '0.75', '7', '2', 'dasani.png', '1', '2026/04/25')";
    if(mysqli_query($conn, $sql)) {
        echo "Insert data to database successfully....";
    }else {
        echo "Error to insert!!!!!";
    }   

?>