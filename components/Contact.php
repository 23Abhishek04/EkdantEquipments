<?php include __DIR__ . '/../header.php'; ?>

        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Contact</h2>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->


        <!-- start contact-pg-section -->
        <section class="contact-pg-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-5 col-md-6 col-sm-8">
                        <div class="section-title">
                            <span>Contact With Us</span>
                            <h2>Call Us Or Fill The Form</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col col-md-7">
                        <!--<form method="post" class="contact-validation-active" id="contact-form-main">-->
                        <form method="post" action="send_email.php">
                            <div>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Name*">
                            </div>
                            <div>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email*">
                            </div>
                            <div>
                                <input type="number" class="form-control" name="phone" id="phone" placeholder="Phone*">
                            </div>
                           <div>
                                <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject*">
                            </div>
                            <div class="fullwidth">
                                <textarea class="form-control" name="note"  id="note" placeholder="Case Description..."></textarea>
                            </div>
                            <div class="submit-area">
                                <button type="submit" class="theme-btn">Submit Now</button>
                                <!--<div id="loader">-->
                                <!--    <i class="ti-reload"></i>-->
                                <!--</div>-->
                            </div>
                            <!--<div class="clearfix error-handling-messages">-->
                            <!--    <div id="success">Thank you</div>-->
                            <!--    <div id="error"> Error occurred while sending email. Please try again later. </div>-->
                            <!--</div>-->
                        </form>
                    </div>  

                    <div class="col col-md-5">
                        <div class="office-info">
                            <div>
                                <h3>Contact Us On </h3>
                                <ul>
                                    <li><i class="ti-mobile"></i> +91 9960463364</li>
                                    <li><i class="ti-mobile"></i> +91 8308382600</li>
                                </ul>
                            </div>
                            <div>
                                <h3>Write Us On</h3>
                                <ul>
                                    <li><i class="ti-email"></i> dk@eepl.co</li>
                                    <li><i class="ti-email"></i> info@eepl.co</li>
                                </ul>
                            </div>
                            <div>
                                <h3>Address</h3>
                                <ul>
                                    <li><i class="ti-location-pin"></i> RH No.A-4 Golden Orchid ,Survey No. -11 ,Plot No. 136, Pradhikaran, Chikhali, Pimpri-Chinchwad, Maharashtra 411019</li>
                                    <li><i class="ti-location-pin"></i> Regd Address- F. No. B-302, Ekdant Heritage, Plot No. 22, Sr. No.- 20, Krushnanagar, Chikhali-Pradhikaran, Chinchwad, Pune-411019</li>
                                </ul>
                            </div>
                        </div>
                    </div>                  
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end contact-pg-section -->


        <!--  start contact-map -->
        <section class="contact-map-section">
            <h2 class="hidden">Contact map</h2>
            <div class="contact-map">
               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d120961.68175100086!2d73.67636799726563!3d18.661637499999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2b970e72a73cb%3A0x841f3692a483c935!2sEkdant%20Equipment&#39;s%20Pvt%20Ltd.!5e0!3m2!1sen!2sin!4v1733984869815!5m2!1sen!2sin" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
        <!-- end contact-map -->


 <?php include __DIR__ . '/../footer.php'; ?>