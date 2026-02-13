<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - a4uWorld</title>
    <link rel="stylesheet" href="Includes/style.css">
    <?php include 'Includes/head_links.php'; ?>
</head>

<body style="background-color: #051f20;">
    <?php include 'Includes/navbar.php'; ?>
    <div class="container-fluid py-4">
        <div class="row align-items-center text-center">
            <!-- Text Section -->
            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <h1 class="contact-heading">Contact Us</h1>
            </div>
            <!-- Image Section -->
            <div class="col-12 col-md-6">
                <img class="img-fluid contact-img" src="Images/contact.png" alt="Contact Icon">
            </div>
        </div>
    </div>
    <!-- Contact Form Start -->
    <div class="container-fluid py-4">
        <div class="row">
            <!-- Form Section -->
            <div class="col-md-6 form-container">
                <div class="row justify-content-center">
                    <div class="col-md-6 sm-12">
                        <!-- HTML Form -->
                        <form action="submit_contact_form.php" method="POST">
                            <div class="form-group mb-4">
                                <input type="text" class="form-control" name="firstName" placeholder="First Name" style="height: 50px; box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.7);" required>
                            </div>
                            <div class="form-group mb-4">
                                <input type="text" class="form-control" name="lastName" placeholder="Last Name" style="height: 50px; box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.7);" required>
                            </div>
                            <div class="form-group mb-4">
                                <input type="tel" class="form-control" name="phoneNumber" placeholder="Phone Number" style="height: 50px; box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.7);" required>
                            </div>
                            <div class="form-group mb-4">
                                <input type="email" class="form-control" name="email" placeholder="Email" style="height: 50px; box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.7);" required>
                            </div>
                            <div class="form-group mb-4">
                                <input type="text" class="form-control" name="budget" placeholder="Budget Overview" style="height: 50px; box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.7);" required>
                            </div>
                            <div class="form-group mb-4">
                                <input type="text" class="form-control" name="companyName" placeholder="Company Name" style="height: 50px; box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.7);" required>
                            </div>
                            <div class="form-group mb-4">
                                <textarea class="form-control" name="message" rows="4" placeholder="Message" style="height: 50px; box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.7);" required></textarea>
                            </div>
                            <div class="d-flex justify-content-center mt-3">
                                <button type="submit" class="btn btn-lg btn-light">
                                    <i class="fa fa-paper-plane"></i> Send Message
                                </button>
                            </div>
                        </form>


                    </div>
                </div>
            </div>


            <!-- Blank Left Half -->
            <div class="col-md-6 d-none d-md-block">
                <div class="row justify-content-center">
                    <div class="col-md-6 sm-12">
                        <p class="text-danger mb-0">\\REACH OUT TO US</p>
                        <div class="text-light">
                            <h1 class="mb-0">Contact Us</h1>
                            <p class="fs-5">Give us a call or drop by anytime, we endeavour to answer all enquiries within 24 hours on business days. We will be happy to answer your questions.</p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-6 sm-12">

                        <div class="text-light">
                            <h1 class="text-danger">
                                <i class="fas fa-map-marker-alt"></i>
                            </h1>
                            <h3 class="mb-0 fw-bold">Our Address:</h3>
                            <h4 class="mb-0">In India</h4>
                            <p class="fs-5">Near The Radiant Hotel, Medical College Road, Gorakhpur, Bangai, Uttar Pradesh 273013</p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-6 sm-12">
                        <div class="text-light">
                            <h1 class="text-warning">
                                <i class="fas fa-envelope"></i>
                            </h1>
                            <h3 class="mb-0 fw-bold">Our MailBox:</h3>
                            <p class="fs-5"><a href="mailto:hello@a4uworld.com" class="email-link text-decoration-none text-light">hello@a4uworld.com</a></p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-6 sm-12">

                        <div class="text-light">
                            <h1 class="text-success"><i class="fas fa-phone-alt"></i></h1>
                            <h3 class="mb-0 fw-bold">Our Phone Number:</h3>
                            <p class="fs-5"><a href="tel:9076640478" class="call-button text-decoration-none text-light"> +91 9076640478</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Embeded Google Map Start -->
    <div class="container-fluid mt-4">
        <h2 class="text-center text-light">Find Us Here</h2>
        <div class="embed-responsive embed-responsive-16by9" style="height: 500px;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3565.151146130586!2d83.17492327543131!3d26.675648076789276!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39913fa73d080c91%3A0x9ed7d52428487b83!2sSingh%20Event%20Planner!5e0!3m2!1sen!2sin!4v1734155781913!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

    <!-- Embeded Google Map Ends -->
    <!-- Contact Form Ends -->
    <?php include 'Includes/footer.php'; ?>
    <?php include 'Includes/body_links.php'; ?>
</body>

</html>