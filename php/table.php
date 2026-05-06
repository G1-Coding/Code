<?php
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
        ],
        [
            "id" => 4,
            "name" => "layla",
            "gender" => "female",
            "age" => 20
        ]
    ];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5 p-4 rounded-3 bg-secondary-subtle" style="width: 800px;">
        <table class="table text-center table-hover">
            <tr class="table-dark">
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Action</th>
            </tr>
            <tbody>
                <?php
                    foreach($data as $value) {
                        echo "
                            <tr>
                                <td>".$value['id']."</td>
                                <td>".$value['name']."</td>
                                <td>".$value['gender']."</td>
                                <td>".$value['age']."</td>
                                <td>
                                    <button class='btn btn-outline-danger'>Delete</button>
                                    <button class='btn btn-outline-warning'>Edit</button>
                                </td>
                            </tr>
                        ";
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>