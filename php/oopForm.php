<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body{
            background: url("https://images.unsplash.com/photo-1506744038136-46273834b3fb");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }
        .blur-bg{
            backdrop-filter: blur(50px);
        }
        .table th,
        .table td,
        .table thead,
        .table tbody,
        .table tr{
            background: transparent !important;
            color: rgb(255, 255, 255) !important;
        }
    </style>
</head>
<body>
    <?php 
        class WhatEver {
            private $name;
            private $email;
            private $pwd;
            public function __construct($name, $email, $pwd) {
                $this->name  = $name;
                $this->email = $email;
                $this->pwd   = $pwd;
            }

            public function name() {
                echo $this->name;
            }

            public function email() {
                echo $this->email;
            }

            public function password() {
                echo $this->pwd;
            }
        }
    ?>
    <div class="container w-25 mt-5 rounded-5 shadow p-3 blur-bg">
        <h2 class="text-center fw-bold fs-1 text-warning">Form</h2>
        <form action="" method="post">
            <div class="mb-2">
                <label for="" class="form-form-label">Name</label>
                <input type="text" class="form-control bg-transparent" placeholder="User Name...." name="name">
            </div>
            <div class="mb-2">
                <label for="" class="form-form-label">Email</label>
                <input type="email" class="form-control bg-transparent" placeholder="Email...." name="email">
            </div>
            <div class="mb-2">
                <label for="" class="form-form-label">Password</label>
                <input type="password" class="form-control bg-transparent" placeholder="Password...." name="pwd">
            </div>
            <div class="mb-2 d-flex justify-content-center mt-3">
                <button type="submit" name="btn" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    <div class="mx-auto mt-5 w-50 shadow">
        <?php
            $object = ""; 
            if(isset($_POST["btn"])) {
                $object = new WhatEver($_POST["name"], $_POST["email"], $_POST["pwd"]);
            }
        ?>
        <table class="table table-hover text-center">
            <thead class="text-warning">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    if(isset($_POST["btn"])) {
                ?>
                        <tr>
                            <td><?php $object->name(); ?></td>
                            <td><?php $object->email(); ?></td>
                            <td><?php $object->password(); ?></td>
                            <td>
                                <button class="btn btn-outline-danger">Delete</button>
                                <button class="btn btn-outline-warning">Edit</button>
                            </td>
                        </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>