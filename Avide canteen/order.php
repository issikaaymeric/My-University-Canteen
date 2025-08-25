<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Form</title>
    <link href="order.css" rel="stylesheet">
  </head>
  <body>
    <?php
    // (A) PROCESS ORDER FORM
    if (isset($_POST["name"])) {
      require "process.php";
      echo $result == ""
        ? "<div class='notify success'>Thank You! We have received your order.</div>"
        : "<div class='notify error'>Error! $result</div>";
    }
    ?>

    <!-- (B) ORDER FORM -->
    <div class="container">
      <div id="form-wrap">
        <img id="form-img" src="img/Avide_logo.jpg" alt="logo">
        <form id="form-order" method="post">
          <h2>Place Your Order</h2>

          <label for="name">Name</label>
          <input type="text" name="name" id="name" required placeholder="Enter your name" value="Name Surname">

          <label for="email">Email</label>
          <input type="email" name="email" id="email" required placeholder="Enter your email" value="user@gmail.com">

          <label for="qty">Quantity</label>
          <input type="number" name="qty" id="qty" required min="1" max="1" value="1">

          <input type="submit" value="Place Order">
        </form>
      </div>
    </div>

    <footer class="footer">
    <div class="footer-container">

        <div class="footer-column">
            <h3>Contact Us</h3>
            <p>Email: info@avide-edu.org</p>
            <p>Phone: +225 47966510 / +225 78649154</p>
            <p>Address: Riviera II, Abidjan, Cocody, Côte d’Ivoire</p>
        </div>

        <div class="footer-column">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Follow Us</h3>
            <ul class="social-icons">
                <li><a href="#"><i class="ri-facebook-fill"></i> Facebook</a></li>
                <li><a href="#"><i class="ri-twitter-x-line"></i> Twitter</a></li>
                <li><a href="#"><i class="ri-instagram-line"></i> Instagram</a></li>
                <li><a href="#"><i class="ri-linkedin-fill"></i> LinkedIn</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Newsletter</h3>
            <p>Subscribe for the latest updates and offers.</p>
            <a href="#" class="newsletter-button">Sign Up</a>
        </div>

        <div class="footer-column legal">
            <h3>Legal</h3>
            <ul>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
            </ul>
        </div>

    </div>
    <div class="footer-bottom">
        <p>© 2025 Africa Vision University. All rights reserved.</p>
    </div>
</footer>
  </body>
</html>
