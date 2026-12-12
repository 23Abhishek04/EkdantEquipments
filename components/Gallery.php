<?php include __DIR__ . '/../header.php' ?>
<style>
/* Gallery Page Styling */
.gallery-page-of-ekdant {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 20px;
  padding: 30px;
}

.gallery-page-of-ekdant-item {
  width: 100%;
  cursor: pointer;
  transition: transform 0.3s ease;
  border-radius: 8px;
  height: 350px;
  object-fit: cover;
  padding: 10px;
  box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;
}

.gallery-page-of-ekdant-item:hover {
  transform: scale(1.05);
  opacity: 0.9;
}

/* Modal Styling */
.modal {
  display: none;
  position: fixed;
  z-index: 99999999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.8);
  opacity: 0;
  transition: opacity 0.3s ease-in-out;
}

.modal.show {
  display: block;
  opacity: 1;
}

.modal-content {
  max-width: 90%;
  max-height: 90%;
  margin: 5% auto;
  display: block;
  width: auto;
  height: auto;
  border-radius: 8px;
}

/* Close Button Styling */
.close {
  position: absolute;
  top: 15px;
  right: 25px;
  color: white;
  font-size: 40px;
  font-weight: bold;
  cursor: pointer;
}

/* Responsive Design */
@media (max-width: 768px) {
  .gallery-page-of-ekdant {
    grid-template-columns: repeat(2, 1fr);
  }
  .gallery-page-of-ekdant-item {
    height: 200px;
  }
}

@media (max-width: 480px) {
  .gallery-page-of-ekdant {
    grid-template-columns: 1fr;
  }
}
@media (min-width: 1200px) {
    .gallery-container {
        width: 1400px;
    }
}
</style>

<body>
    <!-- start page-title -->
    <section class="page-title">
        <div class="container">
            <div class="row">
                <div class="col col-xs-12">
                    <h2>Gallery</h2>
                </div>
            </div> <!-- end row -->
        </div> <!-- end container -->
    </section>        

    <section class="section-padding">
        <div class="container gallery-container">
            <div class="row">
                <div class="col col-md-12">
                    <div class="section-title">
                        <h2 style="text-align:center">Environmental Solutions</h2>
                    </div>
                    <div class="gallery-page-of-ekdant">
                        <?php 
                        // Image Array
                        $images = [
                            "es (1).jpg", "es (2).jpg", "es (3).jpg", "es (4).jpg", 
                            "es (5).jpg", "es (6).jpg", "es (7).jpg", "es (8).jpg",
                            "es (9).jpg", "es (10).jpg", "es (11).jpg", "es (12).jpg",
                            "es (13).jpg", "es (14).jpg", "es (15).jpg", "es (16).jpg",
                            "es (17).jpg", "es (18).jpg", "es (19).jpg", "es (20).jpg", 
                            "es (21).jpg", "es (22).jpg", "es (23).jpg", "es (24).jpg",
                            "es (25).jpg", "es (26).jpg", "es (27).jpg", "es (28).jpg",
                            "es (29).jpg", "es (30).jpg", "es (31).jpg", "es (32).jpg"
                        ];

                        // Loop through the images and display them
                        foreach ($images as $image) {
                            echo '<img src="/assets/images/gallery/Environmental Solution/' . $image . '" alt="Gallery Image" class="gallery-page-of-ekdant-item" loading="lazy">';
                        }
                        ?>
                    </div>
                </div>
            </div>
              <div class="row">
                <div class="col col-md-12">
                    <div class="section-title">
                        <h2 style="text-align:center">Cleaning Equipments</h2>
                    </div>
                    <div class="gallery-page-of-ekdant">
                        <?php 
                        // Image Array
                        $images = [
                            "cleaning (1).jpg", "cleaning (7).jpg", "cleaning (8).jpg",
                            "cleaning (9).jpg", "cleaning (10).jpg", "cleaning (11).jpg"
                        ];

                        // Loop through the images and display them
                        foreach ($images as $image) {
                            echo '<img src="/assets/images/gallery/cleaning/' . $image . '" alt="Gallery Image" class="gallery-page-of-ekdant-item" loading="lazy">';
                        }
                        ?>
                    </div>
                </div>
            </div>
          
             <div class="row">
                <div class="col col-md-12">
                    <div class="section-title">
                        <h2 style="text-align:center">Gardening Equipments</h2>
                    </div>
                    <div class="gallery-page-of-ekdant">
                        <?php 
                        // Image Array
                        $images = [
                            "garden (1).jpg", "garden (1).jpeg","garden (3).jpg", "garden (3).png",
                            "garden (4).jpg", "garden (4).png"
                        ];

                        // Loop through the images and display them
                        foreach ($images as $image) {
                            echo '<img src="/assets/images/gallery/garden/' . $image . '" alt="Gallery Image" class="gallery-page-of-ekdant-item" loading="lazy">';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal for Image Expansion -->
    <div id="imageModal" class="modal">
        <span class="close" id="closeBtn">&times;</span>
        <img class="modal-content" id="expandedImage">
    </div>

    <script>
        // Get modal and elements
        var modal = document.getElementById("imageModal");
        var modalImg = document.getElementById("expandedImage");
        var closeBtn = document.getElementById("closeBtn");
        var images = document.querySelectorAll(".gallery-page-of-ekdant-item");

        // Function to open modal and show clicked image
        images.forEach(function(image) {
            image.onclick = function() {
                modal.classList.add('show');
                modalImg.src = this.src;
            };
        });

        // Function to close modal
        closeBtn.onclick = function() {
            modal.classList.remove('show');
        };

        // Close modal when clicking outside the image
        window.onclick = function(event) {
            if (event.target === modal) {
                modal.classList.remove('show');
            }
        };
    </script>

<?php include __DIR__ . '/../footer.php' ?>
