<?php include __DIR__ . '/../../header.php' ?>
<style>
    .brochure-options2 {
    display: none;
   position: absolute;
    background-color: white;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    z-index: 1000;
    margin-top: 10px;
   
}

.brochure-options2 ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.brochure-options2 ul li {
    padding: 8px 12px;
}

.brochure-options2 ul li a {
    text-decoration: none;
    color: #333;
}

.brochure-options2 ul li a:hover {
    background-color: #f1f1f1;
}

</style>
        <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Dust/Fume Extractor</h2>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->

        <!-- start service-single-section -->
        <section class="service-single-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-md-9 col-md-push-3 productspageofekdant">
                        <div class="service-single-content">
                            <div class="service-single-slider">
                                <img src="/assets/images/DustFume-Extractors.png" alt>
                            </div>
                            <div class="btns eepl-productss">
                                <a href="https://wa.me/8308382600" target="_blank" class="theme-btn eepl-wp-call">Whatsapp Us</a>
                                <a href="mailto:info@eepl.co" class="theme-btn-s3 eepl-wp-call">Enquire Now</a>
                            <!--<a href="/assets/images/pdf/EEPL-Env.pdf" download="EEPL-Env.pdf" class="theme-btn eepl-wp-call">Download Brochure</a>-->
                             <a href="javascript:void(0);" class="theme-btn eepl-wp-call" id="download-btn2">Download Brochure</a>
                           <div id="brochure-options2" class="brochure-options2">
                               <ul>
                                   <li><a href="/assets/images/pdf/EEPL-Env.pdf" download="Brochure_1">EEPL Environmental Solution</a></li>
                                   <li><a href="/assets/images/pdf/Ulmatce.pdf" download="Brochure_3">EEPL ULMATEC NAF</a></li>
                               </ul>
                           </div>
                            
                            </div>
                            <h1>Dust/Fume Extractor</h1>
                            <p>At Ekdant Equipments Pvt. Ltd., we recognize the critical importance of maintaining a clean, safe, and healthy working environment. Our Dust/Fume Extractors are specially designed to provide highly efficient extraction solutions for industrial applications, ensuring the effective removal of airborne dust, fumes, and harmful particles generated during various processes.<br>Whether you're working in manufacturing, welding, woodworking, or other industries, our extractors offer the ideal solution for creating cleaner, safer workspaces that meet both industry standards and regulatory requirements.</p>
                            <div class="benefit clearfix">
                                <div class="details">
                                    <h3>Key Features & Benefits:</h3>
                                    <ul>
                                        <li><span>1</span> High-Efficiency Filtration</li>
                                        <li><span>2</span> Powerful Suction Performance</li>
                                        <li><span>3</span> Energy Efficient</li>
                                        <li><span>4</span> Compact & Durable Design</li>
                                    </ul>
                                     <h3>Explore Our Range of Dust/Fume Extractors</h3>
                                    <p>We offer a variety of Dust/Fume Extractors tailored to meet the needs of different industries and applications. Whether you need a mobile unit for a smaller workspace or a larger, stationary extractor for a factory setting, we have the right solution for you.</p>
                                </div>
                               
                            </div>
                        </div>
                    </div>
                    <div class="col col-md-3 col-md-pull-9">
                        <div class="service-sidebar">
                            <div class="widget service-list-widget">
                                <ul>
                                    <li><a href="/Products/Environmental-Solutions/dust-fume-extractor.php">Dust/Fume Extractor </a></li>
                                    <li><a href="/Products/Environmental-Solutions/wet-seprator.php">Wet Separator</a></li>
                                    <li><a href="/Products/Environmental-Solutions/oil-mist-collector.php"> Oil Mist collector </a></li>
                                        <li><a href="/Products/Environmental-Solutions/air-purifier.php">⁠Air purifier </a></li>
                                            <li><a href="/Products/Environmental-Solutions/ind-vacuum-cleaner.php">Industrial vacuum cleaners </a></li>
                                    <li><a href="/Products/Environmental-Solutions/accessories.php">⁠Accessories</a></li>
                                </ul>
                            </div>
                           <div class="widget download-widget">
                                <ul>
                                    <li><a href="/assets/images/pdf/EEPL-Env.pdf" download="EEPL-Env.pdf"><i class="ti-zip"></i> Download Brochure</a></li>
                                </ul>
                            </div>
                            <div class="widget contact-widget">
                                <div>
                                    <h5>We are experts Team</h5>
                                    <a href="/components/Contact.php">Contact Us Today!</a>
                                </div>
                            </div>
                        </div>                    
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>
<script>
    (function() {
        // Get elements
        const downloadBtn2 = document.getElementById('download-btn2');
        const brochureOptions = document.getElementById('brochure-options2');

        // Toggle the visibility of the options
        downloadBtn2.addEventListener('click', function(e) {
            e.stopPropagation(); // Prevent the document click listener from firing
            // Toggle the display of the options
            brochureOptions.style.display = brochureOptions.style.display === 'block' ? 'none' : 'block';
        });

        // Close the options when clicking outside
        document.addEventListener('click', function(e) {
            if (!downloadBtn2.contains(e.target) && !brochureOptions.contains(e.target)) {
                brochureOptions.style.display = 'none';
            }
        });
    })();
</script>




<?php include __DIR__ . '/../../footer.php' ?>