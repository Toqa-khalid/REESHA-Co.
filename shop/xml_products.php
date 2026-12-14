<?php
$pageTitle = "XML Catalog | Reesha Art Supplies";
include 'header.php';

$xml = simplexml_load_file("products.xml");
?>

<div class="page-head">
    <h1>XML Catalog</h1>
    <p>This page reads products.xml directly, not the database.</p>
</div>

<div class="container">

<?php if ($xml === false) { ?>

    <div class="alert alert-error">Could not read products.xml</div>

<?php } else { ?>

    <p class="section-sub">STORE: <?php echo $xml["store"]; ?> - <?php echo $xml["city"]; ?></p>

    <table border="1">
        <caption>Table 2: Products read from the XML file</caption>
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>In Stock</th>
        </tr>

        <?php foreach ($xml->product as $product) { ?>
        <tr>
            <td><?php echo $product["id"]; ?></td>
            <td><?php echo $product["category"]; ?></td>
            <td><?php echo $product->name; ?></td>
            <td><?php echo $product->description; ?></td>
            <td><?php echo $product->price . " " . $product->price["currency"]; ?></td>
            <td><?php echo ($product->inStock == "true") ? "Yes" : "No"; ?></td>
        </tr>
        <?php } ?>

    </table>

<?php } ?>

</div>

<?php include 'footer.php'; ?>