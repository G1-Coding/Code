<?php
    // for($i = 1; $i <= 10; $i++) {
    //     for($j = 1; $j <= $i; $j++) {
    //         echo $j;
    //     }
    //     echo "<br>";
    // }


    // $i = 10;
    // while($i >= 1) {
    //     $j = $i;
    //     while($j >= 1) {
    //         echo $j;
    //         $j--;
    //     }
    //     echo "<br>";
    //     $i--;
    // }


    // $i = 11;
    // do{
    //     echo $i;
    //     $i -= 4;
    // }while($i >= 7);

    // $arr = ['nana', 'female', 100, true];
    // for($i = 0; $i < count($arr); $i++) {
    //     echo $arr[$i] . "<br>";
    // }
    // foreach($arr as $value) {
    //     echo $value . "<br>";
    // }



    $data = [
        [
            "id" => 1,
            "name" => "nana",
            "gender" => "female",
            "age" => 20
        ],
        [
            "id" => 2,
            "name" => "miya",
            "gender" => "female",
            "age" => 20
        ],
        [
            "id" => 3,
            "name" => "layla",
            "gender" => "female",
            "age" => 20
        ]
    ];

    // echo $data[0]["name"];
    // foreach($data as $value) {
    //     echo $value['id']. "<br>" ;
    //     echo $value['name']. "<br>" ;
    //     echo $value['gender']. "<br>" ;
    //     echo $value['age']. "<br>" ;
    // }
    foreach($data as $value) {
        foreach($value as $newValue) {
            echo $newValue . "<br>";
        }
    }

    

?>