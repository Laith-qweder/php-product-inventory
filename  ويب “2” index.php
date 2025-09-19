<?php
// Start the session (the teacher said to put this at the top)
session_start();

// Let's make our list of products. This is like our database for now.
$products = array(
    array('id' => 1, 'name' => 'Laptop', 'description' => 'A powerful computing device', 'price' => 999.99, 'category' => 'Electronics'),
    array('id' => 2, 'name' => 'Coffee Mug', 'description' => 'Holds your favorite beverage', 'price' => 12.50, 'category' => 'Home')
);

// Let's set up some empty variables we'll need later
$errors = array(); // This will hold any error messages
$submittedData = array(); // This will hold the data the user typed, so we can put it back if there's an error
$successMessage = ''; // We'll put a success message here if adding a product works

// Check if the form was submitted (if the user clicked the "Add Product" button)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1. Get the data from the form and clean it up a bit
    $submittedData['name'] = trim($_POST['name']);
    $submittedData['description'] = trim($_POST['description']);
    $submittedData['price'] = trim($_POST['price']);
    $submittedData['category'] = trim($_POST['category']);

    // 2. Check if the user filled everything out correctly
    // Check Name
    if (empty($submittedData['name'])) {
        $errors['name'] = "Hey, you forgot to give the product a name!";
    }

    // Check Description
    if (empty($submittedData['description'])) {
        $errors['description'] = "You need to describe the product.";
    }

    // Check Price
    if (empty($submittedData['price'])) {
        $errors['price'] = "How much does it cost?";
    } else if (!is_numeric($submittedData['price'])) {
        $errors['price'] = "Price must be a number, like 19.99.";
    } else if ($submittedData['price'] < 0) {
        $errors['price'] = "Price can't be negative!";
    }

    // Check Category
    if (empty($submittedData['category'])) {
        $errors['category'] = "Please pick a category.";
    }

    // 3. If there are NO errors, we can add the new product
    if (empty($errors)) {
        // Figure out the next ID number
        // First, get all the current IDs into a list
        $ids = array();
        foreach ($products as $product) {
            $ids[] = $product['id'];
        }
        // The new ID will be the highest current ID + 1
        $newId = max($ids) + 1;

        // Create the new product array
        $newProduct = array(
            'id' => $newId,
            'name' => $submittedData['name'],
            'description' => $submittedData['description'],
            'price' => floatval($submittedData['price']), // Make sure it's a number with decimals
            'category' => $submittedData['category']
        );

        // Add it to our big list of products
        $products[] = $newProduct;

        // Set a success message
        $successMessage = "Awesome! '" . $newProduct['name'] . "' was added to the inventory.";

        // Clear the form data so the user can type a new product
        $submittedData = array();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Product Inventory</title>
    <!-- Let's use Bootstrap to make it look nice -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 20px; }
        .card { margin-bottom: 20px; box-shadow: 0 .5rem 1rem rgba(0,0,0,.15); }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">📦 My Product Store</h1>
        <p class="text-center text-muted">Manage your inventory here</p>

        <!-- Show a success message if we have one -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Show a general error message if there are any errors -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Oops!</strong> Please check the form below. Something's not quite right.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Left Column: The Form -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">➕ Add a New Product</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <!-- Product Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name</label>
                                <input type="text" class="form-control <?php if(isset($errors['name'])) echo 'is-invalid'; ?>" id="name" name="name" value="<?php echo htmlspecialchars($submittedData['name'] ?? ''); ?>">
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['name']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control <?php if(isset($errors['description'])) echo 'is-invalid'; ?>" id="description" name="description" rows="2"><?php echo htmlspecialchars($submittedData['description'] ?? ''); ?></textarea>
                                <?php if (isset($errors['description'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['description']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <label for="price" class="form-label">Price ($)</label>
                                <input type="number" step="0.01" class="form-control <?php if(isset($errors['price'])) echo 'is-invalid'; ?>" id="price" name="price" value="<?php echo htmlspecialchars($submittedData['price'] ?? ''); ?>">
                                <?php if (isset($errors['price'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['price']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Category Dropdown -->
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select <?php if(isset($errors['category'])) echo 'is-invalid'; ?>" id="category" name="category">
                                    <option value="">-- Choose a Category --</option>
                                    <option value="Electronics" <?php if (isset($submittedData['category']) && $submittedData['category'] == 'Electronics') echo 'selected'; ?>>Electronics</option>
                                    <option value="Home" <?php if (isset($submittedData['category']) && $submittedData['category'] == 'Home') echo 'selected'; ?>>Home</option>
                                    <option value="Clothing" <?php if (isset($submittedData['category']) && $submittedData['category'] == 'Clothing') echo 'selected'; ?>>Clothing</option>
                                    <option value="Other" <?php if (isset($submittedData['category']) && $submittedData['category'] == 'Other') echo 'selected'; ?>>Other</option>
                                </select>
                                <?php if (isset($errors['category'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errors['category']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Add Product</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: The Product Table -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">📋 Current Inventory</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($products)): ?>
                            <p class="text-muted">No products yet. Add your first one!</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Price</th>
                                            <th>Category</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($products as $product): ?>
                                            <tr>
                                                <td><?php echo $product['id']; ?></td>
                                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($product['category']); ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap's JavaScript for things like closing the alerts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>