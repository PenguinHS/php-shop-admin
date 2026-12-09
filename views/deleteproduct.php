<?php 
    include('../models/category.php');
    $categories=Category::read();
  include('../models/product.php');
  $product = Product::read($_GET['id']);
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="col-2 bg-grey">
            
            <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link" href="/views/addcategory.php">Category</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/views/addproduct.php">Product</a>
            </li>
             <li class="nav-item">
              <a class="nav-link" href="/views/categories.php">Categories</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/views/products.php">Products</a>
            </li>
             <li class="nav-item">
              <a class="nav-link" href="/views/register.php">Register</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/views/users.php">User</a>
            </li>
          </ul>
        </div>
        <div class="col-10 bg-danger">

            <form action="/controllers/productcontroller.php" method="post">
              <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
              <div class="mb-3">
                <label for="productName" class="form-label">Name</label>
                <input type="text" class="form-control" name = "productname" value="<?php echo $product['name']; ?>">
              </div>

              <div class="mb-3">
                <label for="productImage" class="form-label">Image</label>
                <input type="text" class="form-control" name="productimage" value="<?php echo $product['image']; ?>">
              </div>

              <div class="mb-3">
                <label for="productPrice" class="form-label">Price</label>
                <input type="number" class="form-control" name = "productprice" value="<?php echo $product['price']; ?>">
              </div>

              <div class="mb-3">
                <label for="productDescription" class="form-label">Description</label>
                <input type="text" class="form-control" name = "productdescription" value="<?php echo $product['description']; ?>">
              </div>

              
             <button type="submit" class="btn btn-primary" name="delete_product">Submit</button>
            </form> 
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
