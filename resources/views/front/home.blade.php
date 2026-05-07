
@include('front.header')
  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

        <div class="carousel-item active">
          <img src="front/assets/img/hero-carousel/hero-carousel-1.jpg" alt="">
          <div class="carousel-container">
            <div>
              <p>المزرعة, دمشق</p>
              <h2><span>للايجار</span>  شقق - فيلات - سويت </h2>
              <a href="property-single.html" class="btn-get-started">rent | $ 180</a>
            </div>
          </div>
        </div><!-- End Carousel Item -->

        <div class="carousel-item">
          <img src="front/assets/img/hero-carousel/hero-carousel-2.jpg" alt="">
          <div class="carousel-container">
            <div>
              <p> مزة غربية</p>
              <h2><span>للبيع</span>  شقق - فيلات - سويت </h2>
              <a href="property-single.html" class="btn-get-started">sale | $ 1056</a>
            </div>
          </div>
        </div><!-- End Carousel Item -->

        <div class="carousel-item">
          <img src="front/assets/img/hero-carousel/hero-carousel-3.jpg" alt="">
          <div class="carousel-container">
            <div>
              <p>الطبالة, جرمانا</p>
              <h2><span>للإيجار</span>  شقق - فيلات - سويت </h2>
              <a href="property-single.html" class="btn-get-started">rent | $ 125</a>
            </div>
          </div>
        </div><!-- End Carousel Item -->

        <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>

        <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
          <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>

        <ol class="carousel-indicators"></ol>

      </div>

    </section><!-- /Hero Section -->

 

 

  </main>

  @include('front.footer')