<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Categories</title>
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

            <form action="../controllers/category.php" method="post">

              <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" aria-describedby="TitleHelp" name = "title">
              </div>

              <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="text" name="image">
              </div>
              
              <button type="submit" class="btn btn-primary">Submit</button>
            </form> 
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
