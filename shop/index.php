<?php
$pageTitle = "Reesha Art Supplies";
include 'header.php';
?>

<div class="hero">
    <div class="hero-text">
        <div class="kicker">PAINTS . BRUSHES . CANVAS</div>
        <h1>Colors for every idea.</h1>
        <p>A small local shop for students and hobby artists.
        Original materials, fair prices, and honest advice
        for anyone starting out.</p>
        <a class="btn" href="products.php">SHOP NOW</a>
    </div>
    <img src="images/watercolor.png" alt="Watercolor set" />
</div>

<div class="trust">
    <div class="trust-item">Original products</div>
    <div class="trust-item">24-hour delivery</div>
    <div class="trust-item">10% student discount</div>
    <div class="trust-item">7-day exchange</div>
</div>

<div class="container">

    <h2 class="section-title">Shop by Category</h2>
    <div class="section-sub">FOUR THINGS EVERY ARTIST NEEDS</div>

    <div style="text-align:center;">
        <div class="category">
            <div class="circle"><img src="images/cat-paints.png" alt="Paints" /></div>
            <h3>Paints</h3>
        </div>
        <div class="category">
            <div class="circle"><img src="images/cat-brushes.png" alt="Brushes" /></div>
            <h3>Brushes</h3>
        </div>
        <div class="category">
            <div class="circle"><img src="images/cat-canvas.png" alt="Canvas" /></div>
            <h3>Canvas</h3>
        </div>
        <div class="category">
            <div class="circle"><img src="images/cat-pencils.png" alt="Pencils" /></div>
            <h3>Pencils</h3>
        </div>
    </div>

    <h2 class="section-title">Best Sellers</h2>
    <div class="section-sub">WHAT OUR CUSTOMERS BUY MOST</div>

    <div style="text-align:center;">
        <div class="product-card">
            <img src="images/watercolor.png" alt="Watercolor set" />
            <h3>Watercolor Set - 48</h3>
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p><span class="price">125.00 SAR</span>
               <span class="old-price">150.00</span></p>
            <a class="btn-small" href="order.php">ORDER NOW</a>
        </div>
        <div class="product-card">
            <img src="images/brushes.png" alt="Brush set" />
            <h3>Brush Set - 16 Pieces</h3>
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9734;</div>
            <p><span class="price">65.00 SAR</span></p>
            <a class="btn-small" href="order.php">ORDER NOW</a>
        </div>
        <div class="product-card">
            <img src="images/pencils.png" alt="Colored pencil set" />
            <h3>Colored Pencils - 120</h3>
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p><span class="price">189.00 SAR</span></p>
            <a class="btn-small" href="order.php">ORDER NOW</a>
        </div>
    </div>

    <div class="story">
        <div class="story-text">
            <div class="kicker">OUR STORY</div>
            <h2>Built for the ones who keep drawing.</h2>
            <p>Reesha started as a single shelf in a family stationery shop.
            Today we stock the materials we use ourselves, and we would
            rather sell you the right brush than the expensive one.</p>
            <a class="btn-small" href="products.php">BROWSE THE SHOP</a>
        </div>
        <img src="images/roundbrush.png" alt="Round brush" />
    </div>

    <h2 class="section-title">Why Shop With Us?</h2>
    <div class="section-sub">FOUR REASONS</div>

    <ul>
        <li>Original products with a 7-day exchange guarantee.</li>
        <li>Same-city delivery within 24 hours.</li>
        <li>10% student discount with a university ID.</li>
        <li>Free advice for beginners on choosing the right tools.</li>
    </ul>

    <h2 class="section-title">Opening Hours and Delivery</h2>
    <div class="section-sub">VISIT US OR ORDER ONLINE</div>

    <table border="1">
        <caption>Table 1: Branch hours and delivery fees</caption>
        <tr>
            <th>Day</th>
            <th>Opens</th>
            <th>Closes</th>
            <th>Delivery Fee</th>
        </tr>
        <tr>
            <td>Sunday - Thursday</td>
            <td>9:00 AM</td>
            <td>10:00 PM</td>
            <td>15 SAR</td>
        </tr>
        <tr>
            <td>Friday</td>
            <td>4:00 PM</td>
            <td>11:00 PM</td>
            <td>20 SAR</td>
        </tr>
        <tr>
            <td>Saturday</td>
            <td>10:00 AM</td>
            <td>10:00 PM</td>
            <td>15 SAR</td>
        </tr>
    </table>

</div>

<?php include 'footer.php'; ?>