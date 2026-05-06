<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .img{
            background-image: url("https://i.pinimg.com/736x/7a/cb/96/7acb961dacc6324b7ca4f52d1f41e36d.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            height: 100vh;
            image-rendering: auto;
        }
        .color{
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(10px); /* for Safari */

            background: rgba(255, 255, 255, 0.001);
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.3);

            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    
        }
        .gradient-text {
            font-family: sans-serif;
            background: linear-gradient(
                270deg,
                #ff6a00,
                #ffcc00,
                #00ffcc,
                #0099ff,
                #cc00ff
            );
            background-size: 400% 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientMove 5s ease infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% }
            50% { background-position: 100% }
            100% { background-position: 0% }
        }
    </style>
</head>
<body>
    <div class="img d-flex align-items-center justify-content-center">
        <div class="m-auto px-4 py-2 rounded-3 color" style="width: 450px;">
        <h2 class="text-warning fw-bold text-center gradient-text">ADD NEW</h2>
        <form action="">
            <div class="mb-3">
                <label for="" class="form-label">Name</label>
                <input type="text" class="form-control bg-transparent" placeholder="Name..." name="name">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Price</label>
                <input type="number" class="form-control bg-transparent" placeholder="Price..." name="price">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Quantity</label>
                <input type="number" class="form-control bg-transparent" placeholder="Quantity..." name="qty">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Category</label>
                <select name="cat" id="" class="form-select bg-transparent">
                    <option value="" disabled selected>Select Category</option> 
                    <option value="1">Ice</option> 
                    <option value="2">Hot</option> 
                    <option value="3">Frappe</option> 
                    <option value="4">Water</option> 
                    <option value="5">Juice</option> 
                    <option value="6">Drinks</option> 
                    <option value="7">Tea</option> 
                </select>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Image</label>
                <input type="text" class="form-control bg-transparent" placeholder="URL..." name="img">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Status</label>
                <div class="d-flex gap-5">
                    <div>
                        <input type="radio" value="1" class="form-check-input" name="check" checked>
                        <label for="" class="form-check-label">Active</label>
                    </div>
                     <div>
                        <input type="radio" value="0" class="form-check-input" name="check">
                        <label for="" class="form-check-label">Inactive</label>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center mb-3">
                <button class="btn btn-success w-50" type="submit" name="save">Save</button>
            </div>
        </form>
        </div>   
    </div>
</body>
</html>