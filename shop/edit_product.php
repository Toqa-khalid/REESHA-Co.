<?php
$pageTitle = "Edit Product | Reesha Art Supplies";
include 'db.php';

$errors  = array();
$success = "";
$id      = 0;

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id    = (int) $_POST["id"];
    $price = trim($_POST["price"]);

    if ($price == "") {
        $errors[] = "Price is required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $errors[] = "Price must be a number greater than 0.";
    }

    if (count($errors) == 0) {

        $sql = "UPDATE products SET price = $price WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            $success = "Price updated successfully.";
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}

$sql     = "SELECT id, name, price, image FROM products WHERE id = $id";
$result  = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

include 'header.php';
?>

<div class="page-head">
    <h1>Edit Product Price</h1>
    <p>Shop owner area.</p>
</div>

<div class="container">

    <?php if ($success != "") { ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
            <a href="products.php">Back to products</a>
        </div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo $error; ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <?php if (!$product) { ?>

        <div class="alert alert-error">
            Product not found. <a href="products.php">Back to products</a>
        </div>

    <?php } else { ?>

        <form class="form-box" action="edit_product.php" method="post">

            <input type="hidden" name="id" value="<?php echo $product["id"]; ?>" />

            <label>Product</label>
            <input type="text" value="<?php echo $product["name"]; ?>" disabled />

            <label for="price">New price in SAR</label>
            <input type="text" id="price" name="price" value="<?php echo $product["price"]; ?>" />

            <input type="submit" class="submit-btn" value="UPDATE PRICE" />

        </form>

    <?php } ?>

</div>

<?php include 'footer.php'; ?>