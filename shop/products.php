<?php
$pageTitle = "Products | Reesha Art Supplies";
include 'db.php';
include 'header.php';
?>

<div class="page-head">
    <h1>Our Products</h1>
    <p>Everything we stock, in one place. All prices include VAT.</p>
</div>

<div class="container">

    <?php
    $sql = "SELECT id, name, description, price, image FROM products";
    $result = mysqli_query($conn, $sql);
    ?>

    <p class="section-sub">WE HAVE <?php echo mysqli_num_rows($result); ?> PRODUCTS IN STOCK</p>

    <div style="text-align:center;">

        <?php
        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {
        ?>

            <div class="product-card">
                <img onmouseover="zoomIn(this)" onmouseout="zoomOut(this)"
                     src="images/<?php echo $row["image"]; ?>"
                     alt="<?php echo $row["name"]; ?>" />

                <h3><?php echo $row["name"]; ?></h3>

                <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>

                <p><span class="price"><?php echo $row["price"]; ?> SAR</span></p>

                <a class="btn-small" href="order.php">ORDER NOW</a>
                <button class="btn-small" onclick="toggleDetails('d<?php echo $row["id"]; ?>', this)">SHOW DETAILS</button>

                <div class="details" id="d<?php echo $row["id"]; ?>">
                    <?php echo $row["description"]; ?>
                                    <p class="card-links">
                    <a href="edit_product.php?id=<?php echo $row["id"]; ?>">Edit price</a>
                    |
                    <a href="delete_product.php?id=<?php echo $row["id"]; ?>"
                       onclick="return confirm('Delete this product?');">Delete</a>
                </p>
                </div>
            </div>

        <?php
            }

        } else {
            echo "<p>No products found.</p>";
        }
        ?>

    </div>

</div>

<?php include 'footer.php'; ?>