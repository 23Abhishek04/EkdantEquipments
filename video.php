<?php include('header.php') ?>
<style>
.gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    max-width: 1600px;
    margin: auto;
    padding: 70px 20px;
}

.video {
    position: relative;
    overflow: hidden;
    cursor: pointer;
    background-color: #000;
    border-radius: 10px;
}

.video-thumbnail {
   width: 500px;
    height: 500px;
    transition: transform 0.3s ease-in-out;
}

.video:hover .video-thumbnail {
    transform: scale(1.05);
}

.expanded-video-container {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: rgba(0, 0, 0, 0.8);
    padding: 20px;
    border-radius: 10px;
    z-index: 1000;
}

#expanded-video-player {
    width: 80vw;
    height: 60vh;
}

#close-btn {
    position: absolute;
    top: 10px;
    right: 20px;
    color: #fff;
    font-size: 30px;
    cursor: pointer;
}

#close-btn:hover {
    color: red;
}
@media (max-width: 1024px) {
    .gallery {
        grid-template-columns: repeat(3, 1fr); 
    }
}

@media (max-width: 768px) {
    .gallery {
        grid-template-columns: repeat(2, 1fr);   
        padding: 30px 20px;
    }
    .video-thumbnail {
    width: 100%;
    height: 300px;
    transition: transform 0.3s ease-in-out;
}
}

@media (max-width: 480px) {
    .gallery {
        grid-template-columns: 1fr; 
         padding: 30px 20px;
    }

    #expanded-video-player {
        width: 90vw;  /* Adjust for very small screens */
        height: 50vh;
    }
}
</style>
        <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Videos</h2>
                    </div>
                </div>
            </div> 
        </section>        
<section style="padding:50px 0 0 0">
   <div class="section-title">
          <h2 style="text-align:center">Environmental Solutions</h2>
   </div>
    <div class="gallery">
       <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038546093?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
         </div>
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038546260?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
         </div>
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495893?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
        <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495863?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
        <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495481?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495570?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div> 
        
    </div>
</section> 
<section style="padding:30px 0 0 0">
   <div class="section-title">
          <h2 style="text-align:center">Bio-degradable Natural Cleaning Agents</h2>
   </div>
    <div class="gallery">
     
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038545985?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
         </div>
        <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038496107?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
        <div class="video" onclick="expandVideo(this)">
             <iframe src="https://player.vimeo.com/video/1038495988?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
    </div>
</section>
<section style="padding:30px 0 0 0">
   <div class="section-title">
          <h2 style="text-align:center">Cleaning Equipments</h2>
   </div>
    <div class="gallery">
      
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495754?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495666?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495640?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
    </div>
</section>
<section style="padding:30px 0 0 0">
   <div class="section-title">
          <h2 style="text-align:center">Gardening Equipments</h2>
   </div>
    <div class="gallery">
        
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495536?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038550584?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
         <div class="video" onclick="expandVideo(this)">
            <iframe src="https://player.vimeo.com/video/1038495481?autoplay=0&loop=1&autopause=0&controls=1&title=0&byline=0&portrait=0&dnt=1&background=0" class="video-thumbnail" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
         </div>
        
       
    </div>
</section>
<?php include('footer.php') ?>