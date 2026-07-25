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

    <body>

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
        <!--===============Banner================-->
        <section class="banner">
            <div class="banner-text-item">
                <div class="banner-heading">
                    <h1>Find your Next tour!</h1>
                </div>
                <form class="form">
                    <input type="text" list="mylist" placeholder="Where would you like to go?">
                    <datalist id="mylist">
                        <option>London</option>
                        <option>Canada</option>
                        <option>Monaco</option>
                        <option>France</option>
                        <option>Japan</option>
                        <option>Switzerland</option>
                        <option>Seoul</option>
                    </datalist>
                    <input type="date" class="date">
                    <a href="<?php echo route('booking'); ?>" class="book">Book Now</a>
                </form>
            </div>
        </section>

        <!--=========Services===============-->
        <section class="services">
            <div class="service-item">
                <img src="images/Local Guides.jpg">
                <h2>8000+ Our Local Guides</h2>
            </div>
            <div class="service-item">
                <img src="images/100.png">
                <h2>100% Trusted Tour Agency</h2>
            </div>
            <div class="service-item">
                <img src="images/28p.jpg">
                <h2>28+ Years of Travel Experience</h2>
            </div>
            <div class="service-item">
                <img src="images/happy.jpg">
                <h2>98% Our Travelers are Happy</h2>
            </div>
        </section>
        <!--==============Places===================-->
        <section class="places">
            <div class="places-text">
                <small>FEATURED TOURS PACKAGES</small>
                <h2>Favourite Places</h2>
            </div>
                <div class="cards">
                    <div class="card">
                        <div class="zoom-img">
                            <div class="img-card">
                                <img
                                    src="images/Goa.jpg">
                            </div>
                        </div>
    
                        <div class="text">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <h2>Enjoy the Butterfly Beach</h2>
                            <p class="cost">₹15500 / Per Person</p>
                            <div class="card-box" >
                                <p class="time">🕓 8 Days</p>
                                <p class="location">✈ Goa</p>
                            </div>
                        </div>
    
                    </div>
                    <div class="card">
                        <div class="zoom-img">
                            <div class="img-card">
                                <img src="images/Rajsthan.jpg">
                            </div>
                        </div>
    
                    <div class="text">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <h2>The Brown and White wilderness</h2>
                            <p class="cost">₹10000 / Per Person</p>
                            <div class="card-box">
                                <p class="time">🕓 3 Days</p>
                                <p class="location">✈ Rajsthan</p>
                    </div>
                 </div>
    
                 </div>
                    <div class="card">
                        <div class="zoom-img">
                            <div class="img-card">
                                <img src="images/chennai.jpg">
                            </div>
                        </div>
    
                        <div class="text">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <h2>Mahabalipuram,Marina Beach</h2>
                            <p class="cost">₹9500/ Per Person</p>
                            <div class="card-box">
                                <p class="time">🕓 3 Days</p>
                                <p class="location">✈ Chennai</p>
                            </div>
                        </div>
    
                    </div>
                    <div class="card">
                        <div class="zoom-img">
                            <div class="img-card">
                                <img
                                    src="images/gujrat.jpg">
                            </div>
                        </div>
    
                        <div class="text">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <h2>Statue of Unity,Somnath Temple</h2>
                            <p class="cost">₹12000 / Per Person</p>
                            <div class="card-box">
                                <p class="time">🕓 5 Days</p>
                                <p class="location">✈ Gujrat</p>
                            </div>
                        </div>
    
                    </div>
                    <div class="card">
                        <div class="zoom-img">
                            <div class="img-card">
                                <img src="images/jammu.jpg">
                            </div>
                        </div>
    
                        <div class="text">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <h2>Mubarak Mandi Palace, Mansar Lake </h2>
                            <p class="cost">₹50500/ Per Person</p>
                            <div class="card-box">
                                <p class="time">🕓 10 Days</p>
                                <p class="location">✈ Jammu & Kashmir</p>
                            </div>
                        </div>
    
                    </div>
                    <div class="card">
                        <div class="zoom-img">
                            <div class="img-card">
                                <img
                                    src="images/himalay.jpg">
                            </div>
                        </div>
    
                        <div class="text">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <h2>Leh Ladakh,Tirthan Valley</h2>
                            <p class="cost">₹14500 / Per Person</p>
                            <div class="card-box">
                                <p class="time">🕓 8 Days</p>
                                <p class="location">✈ Himachal Pradesh</p>
                            </div>
                        </div>
                    </div>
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
</body>

</html>