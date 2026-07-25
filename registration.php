<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/style.css" />
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>

<style>
  body {
    font-family: Arial, sans-serif;
    
  }
  .container {
    width: 500px;
    margin: 0 auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  .form-field {
    margin-bottom: 10px;
  }
  label {
    display: block;
    margin-bottom: 5px;
  }
  input[type="text"],
  input[type="email"],
  input[type="password"],
  input[type="tel"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  select {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  button {
    width: 100%;
    padding: 10px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }
  button:hover {
    background-color: #45a049;
  }
</style>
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
  <br>
  <br>

</section>
<div class="container">
<form>
<div class="form-field">
<label for="fullname">Full Name</label>
<input type="text" id="fullname" name="fullname">
</div>
<div class="form-field">
<label for="email">Email</label>
<input type="email" id="email" name="email">
</div>
<div class="form-field">
  <label for="username">Username</label>
  <input type="text" id="username" name="username">
  </div>
<div class="form-field">
<label for="password">Password</label>
<input type="password" id="password" name="password">
</div>

<div class="form-field">
  <label for="confirmpassword">Confirm Password</label>
  <input type="password" id="confirmpassword" name="confirmpassword">
  </div> 
  
<div class="form-field">
<label for="phonenumber">Phone Number</label>
<input type="tel" id="phonenumber" name="phonenumber">
</div>

<div class="form-field">
<label for="gender">Gender</label>
<select id="gender" name="gender">
<option value="male">Male</option>
<option value="female">Female</option>
<option value="other">Prefer not to say</option>
</select>
</div>
<button type="submit">Register</button>
</form>
</div>
</body>
</html>