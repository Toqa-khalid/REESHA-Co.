<?php
$pageTitle = "Add Product | Reesha Art Supplies";
include 'db.php';

$errors  = array();
$success = "";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name        = test_input($_POST["name"]);
    $description = test_input($_POST["description"]);
    $price       = test_input($_POST["price"]);
    $image       = test_input($_POST["image"]);

    if ($name == "") {
        $errors[] = "Product name is required.";
    } elseif (strlen($name) < 3) {
        $errors[] = "Product name must be at least 3 characters.";
    }

    if ($description == "") {
        $errors[] = "Description is required.";
    }

    if ($price == "") {
        $errors[] = "Price is required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $errors[] = "Price must be a number greater than 0.";
    }

    if ($image == "") {
        $image = "default.png";
    }

    if (count($errors) == 0) {

        $name        = mysqli_real_escape_string($conn, $name);
        $description = mysqli_real_escape_string($conn, $description);
        $image       = mysqli_real_escape_string($conn, $image);

        $sql = "INSERT INTO products (name, description, price, image)
                VALUES ('$name', '$description', $price, '$image')";

        if (mysqli_query($conn, $sql)) {
            $success = "Product added successfully. New id is "
                     . mysqli_insert_id($conn) . ".";
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}

include 'header.php';
?>

<div class="page-head">
    <h1>Add a New Product</h1>
    <p>Shop owner area. New products appear on the products page at once.</p>
</div>

<div class="container">

    <?php if ($success != "") { ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
            <a href="products.php">Go to the products page</a>
        </div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-error">
            <strong>The product was not added:</strong>
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo $error; ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form class="form-box" action="add_product.php" method="post">

        <label for="name">Product Name</label>
        <input type="text" id="name" name="name" />

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"></textarea>

        <label for="price">Price in SAR</label>
        <input type="text" id="price" name="price" />

        <label for="image">Image file name (inside the images folder)</label>
        <input type="text" id="image" name="image" placeholder="example: gouache.png" />

        <input type="submit" class="submit-btn" value="SAVE PRODUCT" />

    </form>

</div>

<?php include 'footer.php'; ?>