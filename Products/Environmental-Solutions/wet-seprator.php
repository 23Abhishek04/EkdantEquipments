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
                        <h2>Wet Separator</h2>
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
                                <img src="/assets/images/wet_separators.png" alt>
                            </div>
                            <div class="btns eepl-productss">
                                <a href="https://wa.me/8308382600" target="_blank" class="theme-btn eepl-wp-call">Whatsapp Us</a>
                                <a href="mailto:info@eepl.co" class="theme-btn-s3 eepl-wp-call">Enquire Now</a>
                                <a href="javascript:void(0);" class="theme-btn eepl-wp-call" id="download-btn2">Download Brochure</a>
                                  <div id="brochure-options2" class="brochure-options2">
                                      <ul>
                                          <li><a href="/assets/images/pdf/EEPL-Env.pdf" download="Brochure_1">EEPL Environmental Solution</a></li>
                                          <li><a href="/assets/images/pdf/Ulmatce.pdf" download="Brochure_3">EEPL ULMATEC NAF</a></li>
                                      </ul>
                                  </div>
                            </div>
                            <h1>Wet Separator</h1>
                            <p>Wet separators are extraction systems that use water as a filter medium in the main filter stage to separate particles from the extracted air. The process air (particles, dust, aerosol) extracted from machines or workplaces is mixed tangentially with the water in the device and collected as sludge in the discharge.<br><br>Wet separators and wet scrubbers from ULMATEC are used in all processes and industries where dry filter systems can only be used to a limited extent or not at all. Our patented devices are mostly used in processes with flying sparks and with wet, sticky, fibrous and often flammable and explosive dusts.</p>
                            <div class="benefit clearfix">
                                <div class="details">
                                    <h3>Modular options: </h3>
                                    <ul>
                                        <li><span>1</span> 4 models and 12 output sizes (S to X | 1.1 - 18.5 kW)</li>
                                        <li><span>2</span>Automatic self-cleaning function SRF</li>
                                        <li><span>3</span> Discharge valve for automatic emptying</li>
                                        <li><span>4</span>Mobile sludge trolley with return pump</li>
                                        <li><span>5</span>Integrated suction hood (patented) and/or extraction arms</li>
                                        <li><span>6</span>Mobile versions</li>
                                    </ul>
                                     <h3>Explore Our Range of Wet Separators</h3>
                                    <p>Our Wet Separators come in various models to meet the specific needs of different industries. Whether you need a compact, mobile unit for smaller tasks or a large, industrial-grade separator for heavy-duty operations, we have a solution tailored to your requirements.</p>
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
        <!-- end service-single-section -->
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