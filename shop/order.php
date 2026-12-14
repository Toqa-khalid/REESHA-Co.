<?php
$pageTitle = "Order Now | Reesha Art Supplies";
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

    $customer_name = test_input($_POST["customer_name"]);
    $email         = test_input($_POST["email"]);
    $phone         = test_input($_POST["phone"]);
    $product       = test_input($_POST["product"]);
    $quantity      = test_input($_POST["quantity"]);
    $address       = test_input($_POST["address"]);

    if ($customer_name == "") {
        $errors[] = "Full name is required.";
    }

    if ($email == "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email format is not valid.";
    }

    if ($phone == "") {
        $errors[] = "Phone number is required.";
    } elseif (!is_numeric($phone) || strlen($phone) != 10) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }

    if ($product == "") {
        $errors[] = "Please choose a product.";
    }

    if ($quantity == "" || !is_numeric($quantity) || $quantity <= 0) {
        $errors[] = "Quantity must be a number greater than 0.";
    }

    if ($address == "") {
        $errors[] = "Delivery address is required.";
    }

    if (count($errors) == 0) {

        $safe_name    = mysqli_real_escape_string($conn, $customer_name);
        $safe_email   = mysqli_real_escape_string($conn, $email);
        $safe_phone   = mysqli_real_escape_string($conn, $phone);
        $safe_product = mysqli_real_escape_string($conn, $product);
        $safe_address = mysqli_real_escape_string($conn, $address);

        $sql = "INSERT INTO orders (customer_name, email, phone, product, quantity, address)
                VALUES ('$safe_name', '$safe_email', '$safe_phone', '$safe_product', $quantity, '$safe_address')";

        if (mysqli_query($conn, $sql)) {
            $success = "Thank you " . $customer_name . "! Your order number is #"
                     . mysqli_insert_id($conn) . ". We will call you on "
                     . $phone . " to confirm.";
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}

include 'header.php';
?>

<div class="page-head">
    <h1>Place Your Order</h1>
    <p>Fill in the form and we will call you to confirm within one day.</p>
</div>

<div class="container">

    <?php if ($success != "") { ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-error">
            <strong>Your order was not sent:</strong>
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo $error; ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form class="form-box" name="orderForm" action="order.php" method="post" onsubmit="return validateOrderForm()">

        <label for="customer_name">Full Name</label>
        <input type="text" id="customer_name" name="customer_name" />

        <label for="email">Email</label>
        <input type="text" id="email" name="email" />

        <label for="phone">Phone (10 digits)</label>
        <input type="text" id="phone" name="phone" />

        <label for="product">Product</label>
        <select id="product" name="product">
            <option value="">-- Select a product --</option>
            <?php
            $list = mysqli_query($conn, "SELECT name, price FROM products");
            while ($p = mysqli_fetch_assoc($list)) {
                echo '<option value="' . $p["name"] . '">'
                   . $p["name"] . ' - ' . $p["price"] . ' SAR</option>';
            }
            ?>
        </select>

        <label for="quantity">Quantity</label>
        <input type="text" id="quantity" name="quantity" value="1" />

        <label for="address">Delivery Address</label>
        <textarea id="address" name="address" rows="4"></textarea>

        <input type="submit" class="submit-btn" value="SEND ORDER" />

    </form>

</div>

<?php include 'footer.php'; ?>