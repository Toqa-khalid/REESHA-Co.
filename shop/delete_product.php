<?php
$pageTitle = "Delete Product | Reesha Art Supplies";
include 'db.php';

$message = "";
$type    = "alert-success";
$id      = 0;

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

if ($id > 0) {

    $sql = "DELETE FROM products WHERE id = $id";

    if (mysqli_query($conn, $sql)) {

        if (mysqli_affected_rows($conn) > 0) {
            $message = "Product number " . $id . " was deleted.";
        } else {
            $message = "No product found with id " . $id . ".";
            $type    = "alert-error";
        }

    } else {
        $message = "Database error: " . mysqli_error($conn);
        $type    = "alert-error";
    }

} else {
    $message = "Invalid product id.";
    $type    = "alert-error";
}

include 'header.php';
?>

<div class="page-head">
    <h1>Delete Product</h1>
</div>

<div class="container">
    <div class="alert <?php echo $type; ?>">
        <?php echo $message; ?>
        <a href="products.php">Back to products</a>
    </div>
</div>

<?php include 'footer.php'; ?>