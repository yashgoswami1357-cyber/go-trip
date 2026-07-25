    <!--===========About Us===============-->
    <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css" />
    <title>Go Trip</title>
</head>
<body>
<?php include 'routes.php'; ?>

      <!--===========Nav Bar=================-->
      <section class="nav-bar">
        <div class="logo">Go Trip</div>
        <ul class="menu">
            <li><a href="<?php echo route('home'); ?>">home</a></li>
            <li><a href="<?php echo route('package'); ?>">package</a></li>
            <li><a href="<?php echo route('about'); ?>">about us</a></li>
            <li><a href="<?php echo route('contact'); ?>">contact us</a></li>
            <li><a href="<?php echo route('login'); ?>">LogIn</a></li>
                <li><a href="<?php echo route('registration'); ?>">Registration</a></li>
        </ul>
        </div>

    </section>
<section class="about">
        <div class="about-img">
            <img src="images/download.jpeg">
        </div>
        <div class="about-text">
            <small>ABOUT OUR COMPANY</small>
            <h2>We are Go Trip Ravels Support Company</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                Ut enim ad minim veniam, quis nostrud</p>

            <label><input type="checkbox" checked>Lorem ipsum dolor sit amet</label>
            <label><input type="checkbox" checked>consectetur adipisicing elit</label>
            <label><input type="checkbox" checked>Architecto atque consequuntur</label>
            <label><input type="checkbox" checked>cupiditate doloremque ducimus</label>
            <a href="#">ABOUT US</a>
        </div>
    </section>
     <!--===========Footer=================-->
 <div class="footer">
    <div class="links">
        <h3>Quick Links</h3>
        <ul>
            <li>Offers & Discounts</li>
            <li>Get Coupon</li>
            <li>Contact Us</li>
            <li>About</li>
        </ul>
    </div>
    <div class="links">
        <h3>New Products</h3>
        <ul>
            <li>Woman Cloth</li>
            <li>Fashion Accessories</li>
            <li>Man Accessories</li>
            <li>Rubber made Toys</li>
        </ul>
    </div>
    <div class="links">
        <h3>Support</h3>
        <ul>
            <li>Frequently Asked Questions</li>
            <li>Report a Payment Issue</li>
            <li>Terms & Conditions</li>
            <li>Privacy Policy</li>
        </ul>
    </div>
  </div>
</body>
</html>
