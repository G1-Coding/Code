<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="">
    <div class="container w-25 rounded-3 shadow mt-5 p-4">
        <h2 class="text-center fw-bold fs-1 text-warning">Form</h2>
        <form action="" method="post">
            <div class="mb-2">
                <label for="" class="form-form-label">Name</label>
                <input type="text" class="form-control" placeholder="User Name...." name="name">
            </div>
            <div class="mb-2">
                <label for="" class="form-form-label">Email</label>
                <input type="email" class="form-control" placeholder="Email...." name="email">
            </div>
            <div class="mb-2">
                <label for="" class="form-form-label">Password</label>
                <input type="password" class="form-control" placeholder="Password...." name="pwd">
            </div>
            <div class="mb-2 d-flex justify-content-center">
                <button type="submit" name="btn" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    <div class="container w-50 rounded-4 shadow mt-5 text-center">
        <?php
            $name = "";
            $email = "";
            $pwd = "";
            if(isset($_POST["btn"])) {
                $name = $_POST["name"];
                $email = $_POST["email"];
                $pwd = $_POST["pwd"];
            }
        ?>
        <table class="table table-hover">
            <thead>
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
                            <td><?= $name ?></td>
                            <td><?= $email ?></td>
                            <td><?= $pwd ?></td>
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
<!-- oop provide 4 form
-Encapsulation -> access modifier private, protected, public 
-Inheritance transfer data 
-polymorphism many form compile time, run time overloading, overriding 
-abstraction hidden data -->
<!-- +overriding two function can have the same name but defferent at parameter number -->