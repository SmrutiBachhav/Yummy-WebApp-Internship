<!-- /About Section -->
<section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>About Us<br></h2>
        <p><span>Learn More</span> <span class="description-title">About Us</span></p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">
          <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
            <img src="{{ $aboutData->img1 ? asset('uploads/'.$aboutData->img1) : asset('user/img/about.jpg') }}" class="img-fluid mb-4" alt="">
            <div class="book-a-table">
              <h3>Book a Table</h3>
              <p>{{ $aboutData->bookContact }}</p>
            </div>
          </div>
          <div class="col-lg-5" data-aos="fade-up" data-aos-delay="250">
            <div class="content ps-0 ps-lg-5">
              <p class="fst-italic">
                {{ $aboutData->description }}
              </p>
              <ul>
                @php
                  //string to array
                  $features = explode(",",$aboutData->features)
                @endphp
                @foreach($features as $feature) 
                    <li><i class="bi bi-check-circle-fill"></i> <span>{{ $feature }}</span></li>
                @endforeach

                {{-- <li><i class="bi bi-check-circle-fill"></i> <span>Ullamco laboris nisi ut aliquip ex ea commodo consequat.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Duis aute irure dolor in reprehenderit in voluptate velit.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate trideta storacalaperda mastiro dolore eu fugiat nulla pariatur.</span></li> --}}
              </ul>
              <p>
                {{ $aboutData->subDescription }}
              </p>

              <div class="position-relative mt-4">
                <img src="{{ asset('user/img/about-2.jpg') }}" class="img-fluid" alt="">
                <a href="{{ asset('uploads/'.$aboutData->video) }}" class="glightbox pulsating-play-btn" data-type="video" data-autoplay="true"></a>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <script>
let lightbox;

function initLightbox() {
    if (lightbox) lightbox.destroy(); // remove old instance
    lightbox = GLightbox({
        selector: '.glightbox',
        autoplayVideos: true,
        loopVideos: false
    });
}

// Initialize on page load
initLightbox();

// Optional: re-initialize after video ends or lightbox closes
document.addEventListener('glightbox_closed', function() {
    initLightbox();
});
</script>
