<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/cont.css" />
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
<div class="background">
  <div class="container">
    <div class="screen">
      <div class="screen-header">
        <div class="screen-header-left">
          <div class="screen-header-button close"></div>
          <div class="screen-header-button maximize"></div>
          <div class="screen-header-button minimize"></div>
        </div>
        <div class="screen-header-right">
          <div class="screen-header-ellipsis"></div>
          <div class="screen-header-ellipsis"></div>
          <div class="screen-header-ellipsis"></div>
        </div>
      </div>
      <div class="screen-body">
        <div class="screen-body-item left">
          <div class="app-title">
            <span>CONTACT</span>
            <span>US</span>
          </div>
          <div class="app-contact">CONTACT INFO : +62 81 314 928 595</div>
        </div>
        <div class="screen-body-item">
          <div class="app-form">
            <div class="app-form-group">
              <input class="app-form-control" placeholder="NAME" value="Darji Parth">
            </div>
            <div class="app-form-group">
              <input class="app-form-control" placeholder="EMAIL">
            </div>
            <div class="app-form-group">
              <input class="app-form-control" placeholder="CONTACT NO">
            </div>
            <div class="app-form-group message">
              <input class="app-form-control" placeholder="MESSAGE">
            </div>
            <div class="app-form-group buttons">
              <button class="app-form-button"><a href="<?php echo route('home'); ?>">CANCEL</a></button>
              <button class="app-form-button">SEND</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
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
