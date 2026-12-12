<?php include __DIR__ . '/../header.php'; ?>
	<style>
.gallery {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 4 columns in a row */
 gap: 30px;
    padding: 50px 20%;
}
.gallery-item{
    width: 180px;
    margin: auto;
}
.gallery-item img {
 width: 150px;
    height: 150px;
    display: block;
    border-radius: 50%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
}
/* Responsive Design */
@media (max-width: 1200px) {
  .gallery {
    grid-template-columns: repeat(3, 1fr); /* 3 columns on medium screens */
  }
}

@media (max-width: 900px) {
  .gallery {
    grid-template-columns: repeat(2, 1fr); /* 2 columns on smaller screens */
  }
}

@media (max-width: 600px) {
  .gallery {
    grid-template-columns: 1fr; /* 1 column on mobile screens */
  }
}
 @media (max-width: 768px) {
  .gallery {
    grid-template-columns: repeat(2, 1fr); /* 2 columns on small screens */
    gap: 10px !important;
    padding: 30px !important;
  }
  .gallery-item {
    width: 150px;
    margin: auto;
}
.gallery-item img {
    width: 150px;
}
}

  </style>	
       <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Clients</h2>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->

 <div class="gallery">
    <div class="gallery-item">
        <img src="/assets/images/partners/client (2).PNG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client.jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (2).JPG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (3).PNG" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/client (3).JPG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (4).PNG" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/client (4).JPG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (5).PNG" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/client (5).JPG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (6).PNG" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/client (6).JPG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (7).PNG" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/client (8).PNG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (9).PNG" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/client (10).PNG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (11).PNG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (1).JPG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (4).PNG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (1).WEBP" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/client (1).PNG" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/client (12).PNG" alt>
    </div>
    
    
    
    
    
    
    
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (1).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (3).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (4).jpeg" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (5).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (6).jpg" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (7).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (8).jpg" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (9).png" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (10).png" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (11).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (12).jpg" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (13).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (14).jpeg" alt>
    </div>
     <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (15).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (16).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (17).jpg" alt>
    </div>
    <div class="gallery-item">
        <img src="/assets/images/partners/clients-1 (18).jpg" alt>
    </div>

    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
  </div>
<?php include __DIR__ . '/../footer.php'; ?>