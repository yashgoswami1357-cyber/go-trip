<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/book.css" />
    <title>Go Trip</title>
</head>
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
  </section>
 <form action="reservation.php" method="post">
  <div class="elem-group">
    <label for="name">Your Name</label>
    <input type="text" id="name" name="visitor_name" placeholder="John Doe" pattern=[A-Z\sa-z]{3,20} required>
  </div>
  <div class="elem-group">
    <label for="email">Your E-mail</label>
    <input type="email" id="email" name="visitor_email" placeholder="john.doe@email.com" required>
  </div>
  <div class="elem-group">
    <label for="phone">Your Phone</label>
    <input type="tel" id="phone" name="visitor_phone" placeholder="498-348-3872" pattern=(\d{3})-?\s?(\d{3})-?\s?(\d{4}) required>
  </div>
  <hr>
  <div class="elem-group inlined">
    <label for="adult">Adults</label>
    <input type="number" id="adult" name="total_adults" placeholder="2" min="1" required>
  </div>
  <div class="elem-group inlined">
    <label for="child">Children</label>
    <input type="number" id="child" name="total_children" placeholder="2" min="0" required>
  </div>
  <div class="elem-group inlined">
    <label for="checkin-date">Check-in Date</label>
    <input type="date" id="checkin-date" name="checkin" required>
  </div>
  <div class="elem-group inlined">
    <label for="checkout-date">Check-out Date</label>
    <input type="date" id="checkout-date" name="checkout" required>
  </div>
  <div class="elem-group inlined">
    <label for="start_form">Start From</label>
    <input type="text" id="adult" name="start_form" placeholder="choose starting point" min="1" required>
  </div>
  <div class="elem-group inlined">
    <label for="to">To </label>
    <input type="text" id="to" name="destination" placeholder="choose destination" min="0" required>
  </div>
  <hr>
  <div class="elem-group">
    <label for="message">Anything Else?</label>
    <textarea id="message" name="visitor_message" placeholder="Tell us anything else that might be important." required></textarea>
  </div>
  <button type="submit">Book My Tour</button>
</form>
</body>
</html>